<?php

use App\Mcp\Servers\ReadingComprehensionServer;
use App\Mcp\Tools\CreateReadingComprehensionTool;
use App\Mcp\Tools\DeleteReadingComprehensionTool;
use App\Mcp\Tools\GetReadingComprehensionTool;
use App\Mcp\Tools\ListReadingComprehensionsTool;
use App\Mcp\Tools\UpdateReadingComprehensionTool;
use App\Models\Language;
use App\Models\ReadingComprehension;

test('the reading comprehension tools are registered', function () {
    ReadingComprehensionServer::tools()->assertRegistered([
        ListReadingComprehensionsTool::class,
        GetReadingComprehensionTool::class,
        CreateReadingComprehensionTool::class,
        UpdateReadingComprehensionTool::class,
        DeleteReadingComprehensionTool::class,
    ]);
});

test('reading comprehensions can be listed and filtered', function () {
    $english = Language::factory()->create(['code' => 'en']);
    $german = Language::factory()->create(['code' => 'de']);
    ReadingComprehension::factory()->for($english)->create(['title' => 'A Day at the Market']);
    ReadingComprehension::factory()->for($german)->create(['title' => 'Ein Tag auf dem Markt']);

    ReadingComprehensionServer::tool(ListReadingComprehensionsTool::class, ['language' => 'en'])
        ->assertOk()
        ->assertStructuredContentCount(1, 'reading_comprehensions')
        ->assertStructuredContentPath('reading_comprehensions.0.title', 'A Day at the Market');
});

test('a reading comprehension can be fetched with its questions', function () {
    $readingComprehension = ReadingComprehension::factory()->create(['title' => 'A Day at the Market']);
    $readingComprehension->knowledgeItem->questions()->create([
        'type' => 'free_text',
        'question' => 'Where did they go?',
        'correct_answer' => 'market',
    ]);

    ReadingComprehensionServer::tool(GetReadingComprehensionTool::class, ['id' => $readingComprehension->id])
        ->assertOk()
        ->assertStructuredContentPaths([
            'title' => 'A Day at the Market',
            'questions.0.question' => 'Where did they go?',
        ]);
});

test('fetching an unknown reading comprehension returns an error', function () {
    ReadingComprehensionServer::tool(GetReadingComprehensionTool::class, ['id' => 999])
        ->assertHasErrors(['999'])
        ->assertSee('not found');
});

test('a reading comprehension can be created', function () {
    Language::factory()->create(['code' => 'en']);

    ReadingComprehensionServer::tool(CreateReadingComprehensionTool::class, [
        'language' => 'en',
        'title' => 'A Day at the Market',
        'content' => 'Content.',
    ])->assertOk();

    $readingComprehension = ReadingComprehension::query()->where('title', 'A Day at the Market')->firstOrFail();
    expect($readingComprehension->knowledge_item_id)->not->toBeNull();
});

test('creating a reading comprehension with an unknown language fails validation', function () {
    ReadingComprehensionServer::tool(CreateReadingComprehensionTool::class, [
        'language' => 'xx',
        'title' => 'A Day at the Market',
        'content' => 'Content.',
    ])->assertHasErrors();
});

test('a reading comprehension can be partially updated', function () {
    $readingComprehension = ReadingComprehension::factory()->create(['title' => 'Old title', 'content' => 'Old content']);

    ReadingComprehensionServer::tool(UpdateReadingComprehensionTool::class, [
        'id' => $readingComprehension->id,
        'content' => 'New content',
    ])->assertOk();

    $readingComprehension->refresh();
    expect($readingComprehension->content)->toBe('New content');
    expect($readingComprehension->title)->toBe('Old title');
});

test('updating an unknown reading comprehension returns an error', function () {
    ReadingComprehensionServer::tool(UpdateReadingComprehensionTool::class, [
        'id' => 999,
        'title' => 'New title',
    ])->assertHasErrors(['999'])->assertSee('not found');
});

test('a reading comprehension can be deleted', function () {
    $readingComprehension = ReadingComprehension::factory()->create();

    ReadingComprehensionServer::tool(DeleteReadingComprehensionTool::class, ['id' => $readingComprehension->id])->assertOk();

    expect($readingComprehension->fresh())->toBeNull();
});

test('deleting an unknown reading comprehension returns an error', function () {
    ReadingComprehensionServer::tool(DeleteReadingComprehensionTool::class, ['id' => 999])
        ->assertHasErrors(['999'])
        ->assertSee('not found');
});
