<?php

namespace App\Mcp\Tools;

use App\Models\Language;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Creates a new language.')]
class CreateLanguageTool extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:10', Rule::unique(Language::class, 'code')],
            'name' => ['required', 'string', 'max:255'],
            'native_name' => ['required', 'string', 'max:255'],
        ]);

        $language = Language::query()->create($validated);

        return Response::text("Created language [{$language->code}].");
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
                ->description('Unique ISO code of the language, e.g. "en".')
                ->required(),
            'name' => $schema->string()
                ->description('English name of the language, e.g. "English".')
                ->required(),
            'native_name' => $schema->string()
                ->description('Name of the language in itself, e.g. "English".')
                ->required(),
        ];
    }
}
