<?php

namespace App\Mcp\Tools;

use App\Mcp\Tools\Concerns\ResolvesQuestionOwner;
use App\Models\Question;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator as ValidatorContract;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Creates a check-question for a lesson or reading comprehension text, identified by its owner (lesson slug or reading_comprehension_id). Multiple-choice questions need at least two options with one marked correct; free-text questions need a correct_answer.')]
class CreateQuestionTool extends Tool
{
    use ResolvesQuestionOwner;

    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $validated = Validator::make($request->all(), [
            ...$this->questionOwnerRules(),
            'type' => ['required', Rule::in([Question::TYPE_MULTIPLE_CHOICE, Question::TYPE_FREE_TEXT])],
            'question' => ['required', 'string'],
            'correct_answer' => ['nullable', 'string', 'required_if:type,'.Question::TYPE_FREE_TEXT],
            'options' => ['required_if:type,'.Question::TYPE_MULTIPLE_CHOICE, 'array', 'min:2'],
            'options.*.text' => ['required_with:options', 'string', 'max:255'],
            'options.*.is_correct' => ['boolean'],
        ])->after(function (ValidatorContract $validator): void {
            $this->validateHasCorrectOption($validator);
        })->validate();

        $knowledgeItemId = $this->resolveOwnerKnowledgeItemId($validated);

        $question = Question::query()->create([
            'knowledge_item_id' => $knowledgeItemId,
            'type' => $validated['type'],
            'question' => $validated['question'],
            'correct_answer' => $validated['correct_answer'] ?? null,
        ]);

        if ($validated['type'] === Question::TYPE_MULTIPLE_CHOICE) {
            foreach ($validated['options'] as $option) {
                $question->options()->create([
                    'text' => $option['text'],
                    'is_correct' => (bool) ($option['is_correct'] ?? false),
                ]);
            }
        }

        return Response::text("Created question [{$question->id}].");
    }

    /**
     * Require at least one correct option for multiple-choice questions.
     */
    private function validateHasCorrectOption(ValidatorContract $validator): void
    {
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
    }

    /**
     * Get the tool's input schema.
     *
     * @return array<string, mixed>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'lesson' => $schema->string()
                ->description('Slug of the lesson this question belongs to. Mutually exclusive with reading_comprehension_id.'),
            'reading_comprehension_id' => $schema->integer()
                ->description('Id of the reading comprehension text this question belongs to. Mutually exclusive with lesson.'),
            'type' => $schema->string()
                ->enum([Question::TYPE_MULTIPLE_CHOICE, Question::TYPE_FREE_TEXT])
                ->description('The kind of question.')
                ->required(),
            'question' => $schema->string()
                ->description('The question prompt.')
                ->required(),
            'correct_answer' => $schema->string()
                ->description('The expected answer, required for free_text questions.'),
            'options' => $schema->array()
                ->items($schema->object([
                    'text' => $schema->string()->required(),
                    'is_correct' => $schema->boolean(),
                ]))
                ->description('At least two options, required for multiple_choice questions. Exactly one or more must have is_correct set to true.'),
        ];
    }
}
