<?php

namespace App\Mcp\Tools;

use App\Models\Language;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Fetches a single language by its ISO code.')]
class GetLanguageTool extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response|ResponseFactory
    {
        $validated = $request->validate([
            'code' => ['required', 'string'],
        ]);

        $language = Language::query()->where('code', $validated['code'])->first();

        if (! $language) {
            return Response::error("Language [{$validated['code']}] not found.");
        }

        return Response::structured([
            'code' => $language->code,
            'name' => $language->name,
            'native_name' => $language->native_name,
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
            'code' => $schema->string()
                ->description('ISO code of the language to fetch, e.g. "en".')
                ->required(),
        ];
    }
}
