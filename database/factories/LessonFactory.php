<?php

namespace Database\Factories;

use App\Models\Language;
use App\Models\Lesson;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lesson>
 */
class LessonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'language_id' => Language::factory(),
            'slug' => fake()->unique()->slug(),
            'title' => fake()->unique()->words(3, true),
            'level' => fake()->randomElement(Lesson::LEVELS),
            'position' => fake()->unique()->numberBetween(1, 1000),
            'content' => fake()->paragraphs(3, true),
        ];
    }
}
