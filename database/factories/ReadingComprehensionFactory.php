<?php

namespace Database\Factories;

use App\Models\KnowledgeItem;
use App\Models\Language;
use App\Models\ReadingComprehension;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReadingComprehension>
 */
class ReadingComprehensionFactory extends Factory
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
            'title' => fake()->unique()->sentence(4),
            'content' => fake()->paragraphs(4, true),
        ];
    }
}
