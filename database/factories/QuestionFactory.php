<?php

namespace Database\Factories;

use App\Models\KnowledgeItem;
use App\Models\Question;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Question>
 */
class QuestionFactory extends Factory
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
            'type' => Question::TYPE_MULTIPLE_CHOICE,
            'question' => fake()->sentence().'?',
            'correct_answer' => null,
        ];
    }

    /**
     * Indicate that the question is multiple choice.
     */
    public function multipleChoice(): static
    {
        return $this->state([
            'type' => Question::TYPE_MULTIPLE_CHOICE,
            'correct_answer' => null,
        ]);
    }

    /**
     * Indicate that the question is free text.
     */
    public function freeText(): static
    {
        return $this->state([
            'type' => Question::TYPE_FREE_TEXT,
            'correct_answer' => fake()->word(),
        ]);
    }
}
