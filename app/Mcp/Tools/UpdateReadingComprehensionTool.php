<?php

namespace App\Mcp\Tools;

use App\Models\Language;
use App\Models\ReadingComprehension;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Updates a reading comprehension text, identified by its id. Only the supplied fields are changed; omitted fields are left as-is.')]
class UpdateReadingComprehensionTool extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $request->validate(['id' => ['required', 'integer']]);

        $readingComprehension = ReadingComprehension::query()->where('id', $request->get('id'))->first();

        if (! $readingComprehension) {
            return Response::error("Reading comprehension [{$request->get('id')}] not found.");
        }

        $validated = $request->validate([
            'language' => ['sometimes', 'string', Rule::exists(Language::class, 'code')],
            'title' => ['sometimes', 'string', 'max:255'],
            'content' => ['sometimes', 'string'],
        ]);

        $attributes = Arr::only($validated, ['title', 'content']);

        if (array_key_exists('language', $validated)) {
            $attributes['language_id'] = Language::query()->where('code', $validated['language'])->value('id');
        }

        if ($attributes !== []) {
            $readingComprehension->update($attributes);
        }

        return Response::text("Updated reading comprehension [{$readingComprehension->id}].");
    }

    /**
     * Get the tool's input schema.
     *
     * @return array<string, mixed>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'id' => $schema->integer()
                ->description('The id of the reading comprehension text to update.')
                ->required(),
            'language' => $schema->string()
                ->description('ISO code of the language this text is written in, e.g. "en".'),
            'title' => $schema->string()
                ->description('Title of the text.'),
            'content' => $schema->string()
                ->description('Full body of the text.'),
        ];
    }
}
