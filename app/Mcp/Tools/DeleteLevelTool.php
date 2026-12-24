<?php

namespace App\Mcp\Tools;

use App\Models\Level;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Deletes a CEFR level by its code. Lessons that reference it have their level cleared.')]
class DeleteLevelTool extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'code' => ['required', 'string'],
        ]);

        $level = Level::query()->where('code', $validated['code'])->first();

        if (! $level) {
            return Response::error("Level [{$validated['code']}] not found.");
        }

        $level->delete();

        return Response::text("Deleted level [{$validated['code']}].");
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
                ->description('The CEFR code of the level to delete.')
                ->required(),
        ];
    }
}
