<?php

namespace App\Mcp\Tools;

use App\Models\ReadingComprehension;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Fetches a single reading comprehension text by id, including its full content and check-questions.')]
class GetReadingComprehensionTool extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response|ResponseFactory
    {
        $validated = $request->validate([
            'id' => ['required', 'integer'],
        ]);

        $readingComprehension = ReadingComprehension::query()
            ->with(['language:id,code', 'knowledgeItem.questions:id,knowledge_item_id,type,question'])
            ->where('id', $validated['id'])
            ->first();

        if (! $readingComprehension) {
            return Response::error("Reading comprehension [{$validated['id']}] not found.");
        }

        return Response::structured([
            'id' => $readingComprehension->id,
            'title' => $readingComprehension->title,
            'language' => $readingComprehension->language?->code,
            'content' => $readingComprehension->content,
            'questions' => $readingComprehension->knowledgeItem->questions
                ->map(fn ($question) => ['id' => $question->id, 'type' => $question->type, 'question' => $question->question])
                ->all(),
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
                ->description('The id of the reading comprehension text to fetch.')
                ->required(),
        ];
    }
}
