<?php

namespace App\Mcp\Tools;

use App\Models\KnowledgeItem;
use App\Models\Language;
use App\Models\Lesson;
use App\Models\Level;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Creates a new lesson in the curriculum, written in Markdown, with an optional list of prerequisite lesson slugs.')]
class CreateLessonTool extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'language' => ['required', 'string', Rule::exists(Language::class, 'code')],
            'slug' => ['required', 'string', 'max:255', Rule::unique(Lesson::class, 'slug')],
            'title' => ['required', 'string', 'max:255'],
            'level' => ['required', 'string', Rule::exists(Level::class, 'code')],
            'position' => ['nullable', 'integer', 'min:0'],
            'content' => ['required', 'string'],
            'prerequisites' => ['array'],
            'prerequisites.*' => ['string', Rule::exists(Lesson::class, 'slug')],
        ]);

        $languageId = Language::query()->where('code', $validated['language'])->value('id');
        $levelId = Level::query()->where('code', $validated['level'])->value('id');

        $lesson = Lesson::query()->create([
            'language_id' => $languageId,
            'knowledge_item_id' => KnowledgeItem::query()->create()->id,
            'level_id' => $levelId,
            'slug' => $validated['slug'],
            'title' => $validated['title'],
            'position' => $validated['position'] ?? 0,
            'content' => $validated['content'],
        ]);

        $prerequisiteIds = Lesson::query()->whereIn('slug', $validated['prerequisites'] ?? [])->pluck('id');
        $lesson->prerequisites()->sync($prerequisiteIds);

        return Response::text("Created lesson [{$lesson->slug}].");
    }

    /**
     * Get the tool's input schema.
     *
     * @return array<string, mixed>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'language' => $schema->string()
                ->description('ISO code of the language this lesson teaches, e.g. "en".')
                ->required(),
            'slug' => $schema->string()
                ->description('Unique, URL-safe identifier, e.g. "present-simple".')
                ->required(),
            'title' => $schema->string()
                ->description('Human-readable lesson title.')
                ->required(),
            'level' => $schema->string()
                ->enum(Level::query()->orderBy('code')->pluck('code')->all())
                ->description('CEFR level.')
                ->required(),
            'position' => $schema->integer()
                ->description('Sort order among lessons; lower appears first.')
                ->default(0),
            'content' => $schema->string()
                ->description('Lesson body, written in Markdown.')
                ->required(),
            'prerequisites' => $schema->array()
                ->items($schema->string())
                ->description('Slugs of lessons that must be completed before this one.')
                ->default([]),
        ];
    }
}
