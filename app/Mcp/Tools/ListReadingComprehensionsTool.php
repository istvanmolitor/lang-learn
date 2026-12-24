<?php

namespace App\Mcp\Tools;

use App\Models\Language;
use App\Models\ReadingComprehension;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Lists reading comprehension texts, optionally filtered by language code.')]
class ListReadingComprehensionsTool extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response|ResponseFactory
    {
        $validated = $request->validate([
            'language' => ['nullable', 'string', Rule::exists(Language::class, 'code')],
        ]);

        $readingComprehensions = ReadingComprehension::query()
            ->with('language:id,code')
            ->when(
                $validated['language'] ?? null,
                fn ($query, string $code) => $query->whereHas('language', fn ($q) => $q->where('code', $code)),
            )
            ->orderBy('title')
            ->get()
            ->map(fn (ReadingComprehension $readingComprehension) => [
                'id' => $readingComprehension->id,
                'title' => $readingComprehension->title,
                'language' => $readingComprehension->language?->code,
            ])
            ->all();

        return Response::structured(['reading_comprehensions' => $readingComprehensions]);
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
                ->description('Only list texts written in this ISO language code, e.g. "en".'),
        ];
    }
}
