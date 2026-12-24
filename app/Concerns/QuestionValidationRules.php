<?php

namespace App\Concerns;

use App\Models\Question;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

trait QuestionValidationRules
{
    /**
     * Get the validation rules used to validate questions.
     *
     * @return array<string, ValidationRule|array<int, ValidationRule|array<mixed>|string>|string>
     */
    protected function questionRules(): array
    {
        return [
            'type' => ['required', Rule::in([Question::TYPE_MULTIPLE_CHOICE, Question::TYPE_FREE_TEXT])],
            'question' => ['required', 'string'],
            'correct_answer' => ['nullable', 'string', 'required_if:type,'.Question::TYPE_FREE_TEXT],
            'options' => ['required_if:type,'.Question::TYPE_MULTIPLE_CHOICE, 'array', 'min:2'],
            'options.*.text' => ['required_with:options', 'string', 'max:255'],
            'options.*.is_correct' => ['boolean'],
        ];
    }

    /**
     * Require at least one correct option for multiple-choice questions.
     */
    protected function withQuestionValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $data = $validator->getData();

            if (($data['type'] ?? null) !== Question::TYPE_MULTIPLE_CHOICE) {
                return;
            }

            $options = is_array($data['options'] ?? null) ? $data['options'] : [];
            $hasCorrectOption = false;

            foreach ($options as $option) {
                if (is_array($option) && ($option['is_correct'] ?? false)) {
                    $hasCorrectOption = true;

                    break;
                }
            }

            if (! $hasCorrectOption) {
                $validator->errors()->add('options', __('At least one option must be marked as correct.'));
            }
        });
    }
}
