<?php

namespace App\Mcp\Tools;

use App\Models\Lesson;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Deletes a lesson by slug. Lessons that listed it as a prerequisite have that link removed.')]
class DeleteLessonTool extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'slug' => ['required', 'string'],
        ]);

        $lesson = Lesson::query()->where('slug', $validated['slug'])->first();

        if (! $lesson) {
            return Response::error("Lesson [{$validated['slug']}] not found.");
        }

        $lesson->delete();

        return Response::text("Deleted lesson [{$validated['slug']}].");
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
                ->description('The slug of the lesson to delete.')
                ->required(),
        ];
    }
}
