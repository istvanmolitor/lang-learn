<?php

namespace App\Mcp\Tools;

use App\Models\ReadingComprehension;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Deletes a reading comprehension text by id.')]
class DeleteReadingComprehensionTool extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'id' => ['required', 'integer'],
        ]);

        $readingComprehension = ReadingComprehension::query()->where('id', $validated['id'])->first();

        if (! $readingComprehension) {
            return Response::error("Reading comprehension [{$validated['id']}] not found.");
        }

        $readingComprehension->delete();

        return Response::text("Deleted reading comprehension [{$validated['id']}].");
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
                ->description('The id of the reading comprehension text to delete.')
                ->required(),
        ];
    }
}
