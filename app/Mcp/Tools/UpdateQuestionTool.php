<?php

namespace App\Mcp\Tools;

use App\Models\Question;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator as ValidatorContract;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Updates a check-question, identified by its id. Only the supplied fields are changed; supplying options replaces the full set.')]
class UpdateQuestionTool extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $request->validate(['id' => ['required', 'integer']]);

        $question = Question::query()->where('id', $request->get('id'))->first();

        if (! $question) {
            return Response::error("Question [{$request->get('id')}] not found.");
        }

        $validated = Validator::make($request->all(), [
            'type' => ['sometimes', Rule::in([Question::TYPE_MULTIPLE_CHOICE, Question::TYPE_FREE_TEXT])],
            'question' => ['sometimes', 'string'],
            'correct_answer' => ['sometimes', 'nullable', 'string'],
            'options' => ['sometimes', 'array', 'min:2'],
            'options.*.text' => ['required_with:options', 'string', 'max:255'],
            'options.*.is_correct' => ['boolean'],
        ])->after(function (ValidatorContract $validator) use ($question): void {
            $this->validateFinalState($validator, $question);
        })->validate();

        $attributes = Arr::only($validated, ['question', 'correct_answer']);

        if (array_key_exists('type', $validated)) {
            $attributes['type'] = $validated['type'];
        }

        if ($attributes !== []) {
            $question->update($attributes);
        }

        if (array_key_exists('options', $validated)) {
            $question->options()->delete();

            foreach ($validated['options'] as $option) {
                $question->options()->create([
                    'text' => $option['text'],
                    'is_correct' => (bool) ($option['is_correct'] ?? false),
                ]);
            }
        }

        return Response::text("Updated question [{$question->id}].");
    }

    /**
     * Validate the question's resulting state once the submitted fields are merged with the existing ones.
     */
    private function validateFinalState(ValidatorContract $validator, Question $question): void
    {
        $data = $validator->getData();
        $type = $data['type'] ?? $question->type;

        if ($type === Question::TYPE_FREE_TEXT) {
            $correctAnswer = array_key_exists('correct_answer', $data) ? $data['correct_answer'] : $question->correct_answer;

            if (blank($correctAnswer)) {
                $validator->errors()->add('correct_answer', __('The correct answer field is required when type is free_text.'));
            }
        }

        if ($type === Question::TYPE_MULTIPLE_CHOICE && array_key_exists('options', $data)) {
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
        }
    }

    /**
     * Get the tool's input schema.
     *
     * @return array<string, mixed>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'id' => $schema->integer()
                ->description('The id of the question to update.')
                ->required(),
            'type' => $schema->string()
                ->enum([Question::TYPE_MULTIPLE_CHOICE, Question::TYPE_FREE_TEXT])
                ->description('The kind of question.'),
            'question' => $schema->string()
                ->description('The question prompt.'),
            'correct_answer' => $schema->string()
                ->description('The expected answer, required when type is (or remains) free_text.'),
            'options' => $schema->array()
                ->items($schema->object([
                    'text' => $schema->string()->required(),
                    'is_correct' => $schema->boolean(),
                ]))
                ->description('Replaces the full set of options. At least two options, one or more marked is_correct, required when type is (or remains) multiple_choice.'),
        ];
    }
}
