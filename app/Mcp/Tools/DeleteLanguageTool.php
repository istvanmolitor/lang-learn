<?php

namespace App\Mcp\Tools;

use App\Models\Language;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Deletes a language by its ISO code. Lessons, decks, and users that reference it are affected per their foreign key constraints.')]
class DeleteLanguageTool extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'code' => ['required', 'string'],
        ]);

        $language = Language::query()->where('code', $validated['code'])->first();

        if (! $language) {
            return Response::error("Language [{$validated['code']}] not found.");
        }

        $language->delete();

        return Response::text("Deleted language [{$validated['code']}].");
    }

    /**
     * Get the tool's input schema.
     *
     * @return array<string, mixed>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'code' => $schema->string()
                ->description('The ISO code of the language to delete.')
                ->required(),
        ];
    }
}
