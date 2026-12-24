<?php

namespace App\Mcp\Tools;

use App\Models\Language;
use App\Models\Lesson;
use App\Models\Level;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Updates a lesson, identified by its current slug. Only the supplied fields are changed; omitted fields are left as-is.')]
class UpdateLessonTool extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $request->validate(['slug' => ['required', 'string']]);

        $lesson = Lesson::query()->where('slug', $request->get('slug'))->first();

        if (! $lesson) {
            return Response::error("Lesson [{$request->get('slug')}] not found.");
        }

        $validated = $request->validate([
            'new_slug' => ['sometimes', 'string', 'max:255', Rule::unique(Lesson::class, 'slug')->ignore($lesson->id)],
            'language' => ['sometimes', 'string', Rule::exists(Language::class, 'code')],
            'title' => ['sometimes', 'string', 'max:255'],
            'level' => ['sometimes', 'string', Rule::exists(Level::class, 'code')],
            'position' => ['sometimes', 'integer', 'min:0'],
            'content' => ['sometimes', 'string'],
            'prerequisites' => ['sometimes', 'array'],
            'prerequisites.*' => ['string', Rule::exists(Lesson::class, 'slug'), Rule::notIn([$lesson->slug])],
        ]);

        $attributes = Arr::only($validated, ['title', 'position', 'content']);

        if (array_key_exists('new_slug', $validated)) {
            $attributes['slug'] = $validated['new_slug'];
        }

        if (array_key_exists('language', $validated)) {
            $attributes['language_id'] = Language::query()->where('code', $validated['language'])->value('id');
        }

        if (array_key_exists('level', $validated)) {
            $attributes['level_id'] = Level::query()->where('code', $validated['level'])->value('id');
        }

        if ($attributes !== []) {
            $lesson->update($attributes);
        }

        if (array_key_exists('prerequisites', $validated)) {
            $prerequisiteIds = Lesson::query()->whereIn('slug', $validated['prerequisites'])->pluck('id');
            $lesson->prerequisites()->sync($prerequisiteIds);
        }

        return Response::text("Updated lesson [{$lesson->fresh()->slug}].");
    }

    /**
     * Get the tool's input schema.
     *
     * @return array<string, mixed>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'slug' => $schema->string()
                ->description('The slug of the lesson to update.')
                ->required(),
            'new_slug' => $schema->string()
                ->description('A new slug, if renaming the lesson.'),
            'language' => $schema->string()
                ->description('ISO code of the language this lesson teaches, e.g. "en".'),
            'title' => $schema->string()
                ->description('Human-readable lesson title.'),
            'level' => $schema->string()
                ->enum(Level::query()->orderBy('code')->pluck('code')->all())
                ->description('CEFR level.'),
            'position' => $schema->integer()
                ->description('Sort order among lessons; lower appears first.'),
            'content' => $schema->string()
                ->description('Lesson body, written in Markdown.'),
            'prerequisites' => $schema->array()
                ->items($schema->string())
                ->description('Replaces the full list of prerequisite lesson slugs.'),
        ];
    }
}
