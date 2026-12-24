<?php

namespace App\Concerns;

use App\Models\Deck;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

trait CardValidationRules
{
    /**
     * Get the validation rules used to validate cards.
     *
     * @return array<string, ValidationRule|array<int, ValidationRule|array<mixed>|string>|string>
     */
    protected function cardRules(): array
    {
        return [
            'front' => ['required', 'string', 'max:255'],
            'back' => ['required', 'string', 'max:255'],
            'deck_ids' => ['array'],
            'deck_ids.*' => [
                'integer',
                Rule::exists(Deck::class, 'id')->where('user_id', $this->user()->id),
            ],
        ];
    }
}
