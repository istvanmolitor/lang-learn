<?php

namespace App\Concerns;

use App\Models\Language;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

trait DeckValidationRules
{
    /**
     * Get the validation rules used to validate decks.
     *
     * @return array<string, array<int, ValidationRule|array<mixed>|string>>
     */
    protected function deckRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'front_language_id' => ['required', 'integer', Rule::exists(Language::class, 'id')],
            'back_language_id' => ['required', 'integer', 'different:front_language_id', Rule::exists(Language::class, 'id')],
        ];
    }
}
