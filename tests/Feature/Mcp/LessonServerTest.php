<?php

use App\Mcp\Servers\LessonServer;
use App\Mcp\Tools\CreateLessonTool;
use App\Mcp\Tools\DeleteLessonTool;
use App\Mcp\Tools\GetLessonTool;
use App\Mcp\Tools\ListLessonsTool;
use App\Mcp\Tools\UpdateLessonTool;
use App\Models\Language;
use App\Models\Lesson;
use App\Models\Level;

test('the lesson tools are registered', function () {
    LessonServer::tools()->assertRegistered([
        ListLessonsTool::class,
        GetLessonTool::class,
        CreateLessonTool::class,
        UpdateLessonTool::class,
        DeleteLessonTool::class,
    ]);
});

test('lessons can be listed and filtered', function () {
    $english = Language::factory()->create(['code' => 'en']);
    $german = Language::factory()->create(['code' => 'de']);
    $a1 = Level::factory()->create(['code' => 'A1']);
    $b1 = Level::factory()->create(['code' => 'B1']);
    Lesson::factory()->for($english)->for($a1)->create(['slug' => 'to-be', 'position' => 10]);
    Lesson::factory()->for($english)->for($b1)->create(['slug' => 'present-perfect', 'position' => 20]);
    Lesson::factory()->for($german)->for($a1)->create(['slug' => 'sein', 'position' => 10]);

    LessonServer::tool(ListLessonsTool::class, ['language' => 'en'])
        ->assertOk()
        ->assertStructuredContentCount(2, 'lessons');

    LessonServer::tool(ListLessonsTool::class, ['language' => 'en', 'level' => 'A1'])
        ->assertOk()
        ->assertStructuredContentPath('lessons.0.slug', 'to-be');
});

test('a lesson can be fetched with its prerequisites and dependents', function () {
    $language = Language::factory()->create(['code' => 'en']);
    $prerequisite = Lesson::factory()->for($language)->create(['slug' => 'to-be']);
    $lesson = Lesson::factory()->for($language)->create(['slug' => 'present-simple']);
    $dependent = Lesson::factory()->for($language)->create(['slug' => 'present-perfect']);
    $lesson->prerequisites()->attach($prerequisite);
    $dependent->prerequisites()->attach($lesson);

    LessonServer::tool(GetLessonTool::class, ['slug' => 'present-simple'])
        ->assertOk()
        ->assertStructuredContentPaths([
            'slug' => 'present-simple',
            'prerequisites' => ['to-be'],
            'dependents' => ['present-perfect'],
        ]);
});

test('fetching an unknown lesson returns an error', function () {
    LessonServer::tool(GetLessonTool::class, ['slug' => 'missing'])
        ->assertHasErrors(['missing'])
        ->assertSee('not found');
});

test('a lesson can be created with prerequisites', function () {
    Language::factory()->create(['code' => 'en']);
    Level::factory()->create(['code' => 'A1']);
    $prerequisite = Lesson::factory()->create(['slug' => 'to-be']);

    LessonServer::tool(CreateLessonTool::class, [
        'language' => 'en',
        'slug' => 'present-simple',
        'title' => 'Present Simple',
        'level' => 'A1',
        'content' => 'Lesson content.',
        'prerequisites' => ['to-be'],
    ])->assertOk();

    $lesson = Lesson::query()->where('slug', 'present-simple')->firstOrFail();
    expect($lesson->level->code)->toBe('A1');
    expect($lesson->prerequisites()->pluck('slug')->all())->toBe(['to-be']);
});

test('creating a lesson with a duplicate slug fails validation', function () {
    Language::factory()->create(['code' => 'en']);
    Level::factory()->create(['code' => 'A1']);
    Lesson::factory()->create(['slug' => 'to-be']);

    LessonServer::tool(CreateLessonTool::class, [
        'language' => 'en',
        'slug' => 'to-be',
        'title' => 'Duplicate',
        'level' => 'A1',
        'content' => 'Content.',
    ])->assertHasErrors();
});

test('creating a lesson with an unknown language fails validation', function () {
    Level::factory()->create(['code' => 'A1']);

    LessonServer::tool(CreateLessonTool::class, [
        'language' => 'xx',
        'slug' => 'to-be',
        'title' => 'The verb to be',
        'level' => 'A1',
        'content' => 'Content.',
    ])->assertHasErrors();
});

test('a lesson can be partially updated', function () {
    $lesson = Lesson::factory()->create(['title' => 'Old title', 'content' => 'Old content']);

    LessonServer::tool(UpdateLessonTool::class, [
        'slug' => $lesson->slug,
        'content' => 'New content',
    ])->assertOk();

    $lesson->refresh();
    expect($lesson->content)->toBe('New content');
    expect($lesson->title)->toBe('Old title');
});

test('updating a lesson can rename its slug and sync prerequisites', function () {
    $lesson = Lesson::factory()->create(['slug' => 'old-slug']);
    $newPrerequisite = Lesson::factory()->create(['slug' => 'new-prerequisite']);

    LessonServer::tool(UpdateLessonTool::class, [
        'slug' => 'old-slug',
        'new_slug' => 'new-slug',
        'prerequisites' => ['new-prerequisite'],
    ])->assertOk();

    $lesson->refresh();
    expect($lesson->slug)->toBe('new-slug');
    expect($lesson->prerequisites()->pluck('slug')->all())->toBe([$newPrerequisite->slug]);
});

test('a lesson cannot be made its own prerequisite', function () {
    $lesson = Lesson::factory()->create();

    LessonServer::tool(UpdateLessonTool::class, [
        'slug' => $lesson->slug,
        'prerequisites' => [$lesson->slug],
    ])->assertHasErrors();
});

test('updating an unknown lesson returns an error', function () {
    LessonServer::tool(UpdateLessonTool::class, [
        'slug' => 'missing',
        'title' => 'New title',
    ])->assertHasErrors(['missing'])->assertSee('not found');
});

test('a lesson can be deleted', function () {
    $lesson = Lesson::factory()->create();

    LessonServer::tool(DeleteLessonTool::class, ['slug' => $lesson->slug])->assertOk();

    expect($lesson->fresh())->toBeNull();
});

test('deleting a lesson removes it from dependents prerequisites', function () {
    $prerequisite = Lesson::factory()->create();
    $dependent = Lesson::factory()->create();
    $dependent->prerequisites()->attach($prerequisite);

    LessonServer::tool(DeleteLessonTool::class, ['slug' => $prerequisite->slug])->assertOk();

    expect($dependent->prerequisites()->count())->toBe(0);
});

test('deleting an unknown lesson returns an error', function () {
    LessonServer::tool(DeleteLessonTool::class, ['slug' => 'missing'])
        ->assertHasErrors(['missing'])
        ->assertSee('not found');
});
