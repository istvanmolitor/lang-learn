<?php

namespace App\Concerns;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

trait KnowledgeItemReviewValidationRules
{
    /**
     * Get the validation rules used to validate knowledge item reviews.
     *
     * @return array<string, ValidationRule|array<int, ValidationRule|array<mixed>|string>|string>
     */
    protected function knowledgeItemReviewRules(): array
    {
        return [
            'difficulty' => ['required', 'string', Rule::in(['again', 'hard', 'good', 'easy'])],
        ];
    }
}
