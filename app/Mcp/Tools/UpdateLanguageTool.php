<?php

namespace App\Mcp\Tools;

use App\Models\Language;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Updates a language, identified by its current ISO code. Only the supplied fields are changed; omitted fields are left as-is.')]
class UpdateLanguageTool extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $request->validate(['code' => ['required', 'string']]);

        $language = Language::query()->where('code', $request->get('code'))->first();

        if (! $language) {
            return Response::error("Language [{$request->get('code')}] not found.");
        }

        $validated = $request->validate([
            'new_code' => ['sometimes', 'string', 'max:10', Rule::unique(Language::class, 'code')->ignore($language->id)],
            'name' => ['sometimes', 'string', 'max:255'],
            'native_name' => ['sometimes', 'string', 'max:255'],
        ]);

        $attributes = Arr::only($validated, ['name', 'native_name']);

        if (array_key_exists('new_code', $validated)) {
            $attributes['code'] = $validated['new_code'];
        }

        if ($attributes !== []) {
            $language->update($attributes);
        }

        return Response::text("Updated language [{$language->fresh()->code}].");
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
                ->description('The ISO code of the language to update.')
                ->required(),
            'new_code' => $schema->string()
                ->description('A new ISO code, if renaming the language.'),
            'name' => $schema->string()
                ->description('English name of the language, e.g. "English".'),
            'native_name' => $schema->string()
                ->description('Name of the language in itself, e.g. "English".'),
        ];
    }
}
