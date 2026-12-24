<?php

namespace App\Mcp\Tools;

use App\Models\Language;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Lists every language known to the app, identified by its ISO code.')]
class ListLanguagesTool extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response|ResponseFactory
    {
        $languages = Language::query()
            ->orderBy('name')
            ->get(['code', 'name', 'native_name'])
            ->map(fn (Language $language) => [
                'code' => $language->code,
                'name' => $language->name,
                'native_name' => $language->native_name,
            ])
            ->all();

        return Response::structured(['languages' => $languages]);
    }

    /**
     * Get the tool's input schema.
     *
     * @return array<string, mixed>
     */
    public function schema(JsonSchema $schema): array
    {
        return [];
    }
}
