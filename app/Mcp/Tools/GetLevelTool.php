<?php

namespace App\Mcp\Tools;

use App\Models\Level;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Fetches a single CEFR level by its code.')]
class GetLevelTool extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response|ResponseFactory
    {
        $validated = $request->validate([
            'code' => ['required', 'string'],
        ]);

        $level = Level::query()->where('code', $validated['code'])->first();

        if (! $level) {
            return Response::error("Level [{$validated['code']}] not found.");
        }

        return Response::structured([
            'code' => $level->code,
            'name' => $level->name,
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
                ->description('CEFR code of the level to fetch, e.g. "A1".')
                ->required(),
        ];
    }
}
