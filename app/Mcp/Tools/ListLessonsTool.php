<?php

namespace App\Mcp\Tools;

use App\Models\Language;
use App\Models\Lesson;
use App\Models\Level;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Lists the lessons in the curriculum, optionally filtered by language code or CEFR level.')]
class ListLessonsTool extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response|ResponseFactory
    {
        $validated = $request->validate([
            'language' => ['nullable', 'string', Rule::exists(Language::class, 'code')],
            'level' => ['nullable', 'string', Rule::exists(Level::class, 'code')],
        ]);

        $lessons = Lesson::query()
            ->with(['language:id,code', 'level:id,code'])
            ->when(
                $validated['language'] ?? null,
                fn ($query, string $code) => $query->whereHas('language', fn ($q) => $q->where('code', $code)),
            )
            ->when(
                $validated['level'] ?? null,
                fn ($query, string $code) => $query->whereHas('level', fn ($q) => $q->where('code', $code)),
            )
            ->orderBy('position')
            ->get()
            ->map(fn (Lesson $lesson) => [
                'slug' => $lesson->slug,
                'title' => $lesson->title,
                'level' => $lesson->level?->code,
                'language' => $lesson->language?->code,
                'position' => $lesson->position,
            ])
            ->all();

        return Response::structured(['lessons' => $lessons]);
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
                ->description('Only list lessons that teach this ISO language code, e.g. "en".'),
            'level' => $schema->string()
                ->enum(Level::query()->orderBy('code')->pluck('code')->all())
                ->description('Only list lessons at this CEFR level.'),
        ];
    }
}
