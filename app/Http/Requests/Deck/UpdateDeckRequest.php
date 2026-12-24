<?php

namespace App\Http\Requests\Deck;

use App\Concerns\DeckValidationRules;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateDeckRequest extends FormRequest
{
    use DeckValidationRules;

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return $this->deckRules();
    }
}
