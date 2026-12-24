<?php

use App\Models\Lesson;
use Database\Seeders\LanguageSeeder;
use Database\Seeders\LessonSeeder;
use Database\Seeders\LevelSeeder;

test('lesson markdown files are seeded into the database', function () {
    $this->seed(LanguageSeeder::class);
    $this->seed(LevelSeeder::class);
    $this->seed(LessonSeeder::class);

    $lesson = Lesson::query()->where('slug', 'present-simple')->firstOrFail();

    expect($lesson->title)->toBe('Egyszerű jelen idő (Present Simple)')
        ->and($lesson->level->code)->toBe('A1')
        ->and($lesson->content)->toContain('do/does')
        ->and($lesson->language->code)->toBe('en');
});

test('lesson prerequisites declared in front matter are linked by slug', function () {
    $this->seed(LanguageSeeder::class);
    $this->seed(LevelSeeder::class);
    $this->seed(LessonSeeder::class);

    $presentSimple = Lesson::query()->where('slug', 'present-simple')->firstOrFail();
    $toBe = Lesson::query()->where('slug', 'to-be')->firstOrFail();
    $presentPerfect = Lesson::query()->where('slug', 'present-perfect')->firstOrFail();

    expect($presentSimple->prerequisites()->pluck('slug')->all())->toBe(['to-be'])
        ->and($toBe->dependents()->pluck('slug')->all())->toContain('present-simple')
        ->and($presentPerfect->prerequisites()->pluck('slug')->sort()->values()->all())
        ->toBe(['past-simple', 'present-continuous']);
});

test('re-seeding lessons is idempotent', function () {
    $this->seed(LanguageSeeder::class);
    $this->seed(LevelSeeder::class);
    $this->seed(LessonSeeder::class);
    $this->seed(LessonSeeder::class);

    expect(Lesson::count())->toBe(18);
});
