<?php

namespace Database\Factories;

use App\Models\Card;
use App\Models\KnowledgeItem;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Card>
 */
class CardFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'knowledge_item_id' => KnowledgeItem::factory(),
            'front' => fake()->unique()->word(),
            'back' => fake()->unique()->word(),
        ];
    }
}
