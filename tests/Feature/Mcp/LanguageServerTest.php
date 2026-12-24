<?php

use App\Mcp\Servers\LanguageServer;
use App\Mcp\Tools\CreateLanguageTool;
use App\Mcp\Tools\DeleteLanguageTool;
use App\Mcp\Tools\GetLanguageTool;
use App\Mcp\Tools\ListLanguagesTool;
use App\Mcp\Tools\UpdateLanguageTool;
use App\Models\Language;

test('the language tools are registered', function () {
    LanguageServer::tools()->assertRegistered([
        ListLanguagesTool::class,
        GetLanguageTool::class,
        CreateLanguageTool::class,
        UpdateLanguageTool::class,
        DeleteLanguageTool::class,
    ]);
});

test('languages can be listed', function () {
    Language::factory()->create(['code' => 'en', 'name' => 'English']);
    Language::factory()->create(['code' => 'de', 'name' => 'German']);

    LanguageServer::tool(ListLanguagesTool::class, [])
        ->assertOk()
        ->assertStructuredContentCount(2, 'languages');
});

test('a language can be fetched by code', function () {
    Language::factory()->create(['code' => 'en', 'name' => 'English', 'native_name' => 'English']);

    LanguageServer::tool(GetLanguageTool::class, ['code' => 'en'])
        ->assertOk()
        ->assertStructuredContentPaths(['code' => 'en', 'name' => 'English']);
});

test('fetching an unknown language returns an error', function () {
    LanguageServer::tool(GetLanguageTool::class, ['code' => 'xx'])
        ->assertHasErrors(['xx'])
        ->assertSee('not found');
});

test('a language can be created', function () {
    LanguageServer::tool(CreateLanguageTool::class, [
        'code' => 'en',
        'name' => 'English',
        'native_name' => 'English',
    ])->assertOk();

    expect(Language::query()->where('code', 'en')->exists())->toBeTrue();
});

test('creating a language with a duplicate code fails validation', function () {
    Language::factory()->create(['code' => 'en']);

    LanguageServer::tool(CreateLanguageTool::class, [
        'code' => 'en',
        'name' => 'English',
        'native_name' => 'English',
    ])->assertHasErrors();
});

test('a language can be partially updated', function () {
    $language = Language::factory()->create(['code' => 'en', 'name' => 'Old name']);

    LanguageServer::tool(UpdateLanguageTool::class, [
        'code' => 'en',
        'name' => 'New name',
    ])->assertOk();

    expect($language->fresh()->name)->toBe('New name');
});

test('updating a language can rename its code', function () {
    Language::factory()->create(['code' => 'en']);

    LanguageServer::tool(UpdateLanguageTool::class, [
        'code' => 'en',
        'new_code' => 'eng',
    ])->assertOk();

    expect(Language::query()->where('code', 'eng')->exists())->toBeTrue();
});

test('updating an unknown language returns an error', function () {
    LanguageServer::tool(UpdateLanguageTool::class, [
        'code' => 'xx',
        'name' => 'New name',
    ])->assertHasErrors(['xx'])->assertSee('not found');
});

test('a language can be deleted', function () {
    $language = Language::factory()->create(['code' => 'en']);

    LanguageServer::tool(DeleteLanguageTool::class, ['code' => 'en'])->assertOk();

    expect($language->fresh())->toBeNull();
});

test('deleting an unknown language returns an error', function () {
    LanguageServer::tool(DeleteLanguageTool::class, ['code' => 'xx'])
        ->assertHasErrors(['xx'])
        ->assertSee('not found');
});
