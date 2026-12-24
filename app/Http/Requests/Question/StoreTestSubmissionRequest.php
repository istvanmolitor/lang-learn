<?php

namespace App\Http\Requests\Question;

use App\Models\KnowledgeItem;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTestSubmissionRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var KnowledgeItem $knowledgeItem */
        $knowledgeItem = $this->route('knowledgeItem');

        return [
            'answers' => ['required', 'array'],
            'answers.*.question_id' => [
                'required',
                'integer',
                Rule::exists('questions', 'id')->where('knowledge_item_id', $knowledgeItem->id),
            ],
            'answers.*.option_id' => ['nullable', 'integer', 'exists:question_options,id'],
            'answers.*.answer' => ['nullable', 'string'],
        ];
    }
}
