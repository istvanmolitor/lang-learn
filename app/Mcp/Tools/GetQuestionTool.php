<?php

namespace App\Mcp\Tools;

use App\Models\Question;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Fetches a single check-question by id, including its options.')]
class GetQuestionTool extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response|ResponseFactory
    {
        $validated = $request->validate([
            'id' => ['required', 'integer'],
        ]);

        $question = Question::query()
            ->with('options:id,question_id,text,is_correct')
            ->where('id', $validated['id'])
            ->first();

        if (! $question) {
            return Response::error("Question [{$validated['id']}] not found.");
        }

        return Response::structured([
            'id' => $question->id,
            'type' => $question->type,
            'question' => $question->question,
            'correct_answer' => $question->correct_answer,
            'options' => $question->options->map(fn ($option) => [
                'text' => $option->text,
                'is_correct' => $option->is_correct,
            ])->all(),
        ]);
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
                ->description('The id of the question to fetch.')
                ->required(),
        ];
    }
}
