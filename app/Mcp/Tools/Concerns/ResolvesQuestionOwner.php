<?php

namespace App\Mcp\Tools\Concerns;

use App\Models\Lesson;
use App\Models\ReadingComprehension;
use Illuminate\Validation\Rule;

trait ResolvesQuestionOwner
{
    /**
     * Get the validation rules used to identify the owner of a question.
     *
     * @return array<string, array<int, mixed>>
     */
    protected function questionOwnerRules(): array
    {
        return [
            'lesson' => ['required_without:reading_comprehension_id', 'prohibits:reading_comprehension_id', 'string', Rule::exists(Lesson::class, 'slug')],
            'reading_comprehension_id' => ['required_without:lesson', 'prohibits:lesson', 'integer', Rule::exists(ReadingComprehension::class, 'id')],
        ];
    }

    /**
     * Resolve the knowledge item id of the owner identified in the validated data.
     *
     * @param  array<string, mixed>  $validated
     */
    protected function resolveOwnerKnowledgeItemId(array $validated): ?int
    {
        if (array_key_exists('lesson', $validated)) {
            return Lesson::query()->where('slug', $validated['lesson'])->value('knowledge_item_id');
        }

        return ReadingComprehension::query()->where('id', $validated['reading_comprehension_id'])->value('knowledge_item_id');
    }
}
