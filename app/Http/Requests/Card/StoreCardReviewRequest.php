<?php

namespace App\Http\Requests\Card;

use App\Concerns\KnowledgeItemReviewValidationRules;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCardReviewRequest extends FormRequest
{
    use KnowledgeItemReviewValidationRules;

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return $this->knowledgeItemReviewRules();
    }
}
