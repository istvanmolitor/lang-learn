<?php

namespace App\Concerns;

use App\Models\Language;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

trait LanguageValidationRules
{
    /**
     * Get the validation rules used to validate languages.
     *
     * @return array<string, array<int, Unique|ValidationRule|array<mixed>|string>>
     */
    protected function languageRules(?int $languageId = null): array
    {
        return [
            'code' => [
                'required',
                'string',
                'max:10',
                $languageId === null
                    ? Rule::unique(Language::class)
                    : Rule::unique(Language::class)->ignore($languageId),
            ],
            'name' => ['required', 'string', 'max:255'],
            'native_name' => ['required', 'string', 'max:255'],
        ];
    }
}
