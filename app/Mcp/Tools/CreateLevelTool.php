<?php

namespace App\Mcp\Tools;

use App\Models\Level;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Creates a new CEFR level.')]
class CreateLevelTool extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:10', Rule::unique(Level::class, 'code')],
            'name' => ['required', 'string', 'max:255'],
        ]);

        $level = Level::query()->create($validated);

        return Response::text("Created level [{$level->code}].");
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
                ->description('Unique CEFR code of the level, e.g. "A1".')
                ->required(),
            'name' => $schema->string()
                ->description('Human-readable name of the level, e.g. "Beginner".')
                ->required(),
        ];
    }
}
