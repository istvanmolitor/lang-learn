<?php

namespace App\Mcp\Tools;

use App\Models\Question;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Deletes a check-question by id, along with its options.')]
class DeleteQuestionTool extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'id' => ['required', 'integer'],
        ]);

        $question = Question::query()->where('id', $validated['id'])->first();

        if (! $question) {
            return Response::error("Question [{$validated['id']}] not found.");
        }

        $question->delete();

        return Response::text("Deleted question [{$validated['id']}].");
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
                ->description('The id of the question to delete.')
                ->required(),
        ];
    }
}
