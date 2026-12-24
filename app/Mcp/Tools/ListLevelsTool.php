<?php

namespace App\Mcp\Tools;

use App\Models\Level;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Lists every CEFR level known to the app, identified by its code.')]
class ListLevelsTool extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response|ResponseFactory
    {
        $levels = Level::query()
            ->orderBy('code')
            ->get(['code', 'name'])
            ->map(fn (Level $level) => [
                'code' => $level->code,
                'name' => $level->name,
            ])
            ->all();

        return Response::structured(['levels' => $levels]);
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
