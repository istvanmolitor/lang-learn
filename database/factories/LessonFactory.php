<?php

namespace Database\Factories;

use App\Models\KnowledgeItem;
use App\Models\Language;
use App\Models\Lesson;
use App\Models\Level;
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
            'knowledge_item_id' => KnowledgeItem::factory(),
            'level_id' => Level::factory(),
            'slug' => fake()->unique()->slug(),
            'title' => fake()->unique()->words(3, true),
            'position' => fake()->unique()->numberBetween(1, 1000),
            'content' => fake()->paragraphs(3, true),
        ];
    }
}
