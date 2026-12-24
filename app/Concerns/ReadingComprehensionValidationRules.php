<?php

namespace App\Concerns;

use App\Models\Language;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

trait ReadingComprehensionValidationRules
{
    /**
     * Get the validation rules used to validate reading comprehension texts.
     *
     * @return array<string, ValidationRule|array<int, ValidationRule|array<mixed>|string>|string>
     */
    protected function readingComprehensionRules(): array
    {
        return [
            'language_id' => ['required', 'integer', Rule::exists(Language::class, 'id')],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ];
    }
}
