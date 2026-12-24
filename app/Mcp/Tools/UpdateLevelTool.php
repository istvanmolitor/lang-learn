<?php

namespace App\Mcp\Tools;

use App\Models\Level;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Updates a CEFR level, identified by its current code. Only the supplied fields are changed; omitted fields are left as-is.')]
class UpdateLevelTool extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $request->validate(['code' => ['required', 'string']]);

        $level = Level::query()->where('code', $request->get('code'))->first();

        if (! $level) {
            return Response::error("Level [{$request->get('code')}] not found.");
        }

        $validated = $request->validate([
            'new_code' => ['sometimes', 'string', 'max:10', Rule::unique(Level::class, 'code')->ignore($level->id)],
            'name' => ['sometimes', 'string', 'max:255'],
        ]);

        $attributes = Arr::only($validated, ['name']);

        if (array_key_exists('new_code', $validated)) {
            $attributes['code'] = $validated['new_code'];
        }

        if ($attributes !== []) {
            $level->update($attributes);
        }

        return Response::text("Updated level [{$level->fresh()->code}].");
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
                ->description('The CEFR code of the level to update.')
                ->required(),
            'new_code' => $schema->string()
                ->description('A new CEFR code, if renaming the level.'),
            'name' => $schema->string()
                ->description('Human-readable name of the level, e.g. "Beginner".'),
        ];
    }
}
