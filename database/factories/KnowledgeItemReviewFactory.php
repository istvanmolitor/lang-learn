<?php

namespace Database\Factories;

use App\Models\KnowledgeItem;
use App\Models\KnowledgeItemReview;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<KnowledgeItemReview>
 */
class KnowledgeItemReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'knowledge_item_id' => KnowledgeItem::factory(),
            'user_id' => User::factory(),
            'difficulty' => fake()->randomElement(['again', 'hard', 'good', 'easy']),
        ];
    }
}
