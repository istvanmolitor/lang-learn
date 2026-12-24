<?php

namespace App\Mcp\Tools;

use App\Models\Lesson;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Fetches a single lesson by slug, including its full Markdown content, prerequisites, and dependents.')]
class GetLessonTool extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response|ResponseFactory
    {
        $validated = $request->validate([
            'slug' => ['required', 'string'],
        ]);

        $lesson = Lesson::query()
            ->where('slug', $validated['slug'])
            ->with([
                'language:id,code',
                'level:id,code',
                'prerequisites:id,slug,title',
                'dependents:id,slug,title',
            ])
            ->first();

        if (! $lesson) {
            return Response::error("Lesson [{$validated['slug']}] not found.");
        }

        return Response::structured([
            'slug' => $lesson->slug,
            'title' => $lesson->title,
            'level' => $lesson->level?->code,
            'language' => $lesson->language?->code,
            'position' => $lesson->position,
            'content' => $lesson->content,
            'prerequisites' => $lesson->prerequisites->pluck('slug')->all(),
            'dependents' => $lesson->dependents->pluck('slug')->all(),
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
            'slug' => $schema->string()
                ->description('The slug of the lesson to fetch, e.g. "present-simple".')
                ->required(),
        ];
    }
}
