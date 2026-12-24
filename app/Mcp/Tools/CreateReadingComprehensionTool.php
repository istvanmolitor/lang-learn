<?php

namespace App\Mcp\Tools;

use App\Models\KnowledgeItem;
use App\Models\Language;
use App\Models\ReadingComprehension;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Creates a new reading comprehension text.')]
class CreateReadingComprehensionTool extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'language' => ['required', 'string', Rule::exists(Language::class, 'code')],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ]);

        $languageId = Language::query()->where('code', $validated['language'])->value('id');

        $readingComprehension = ReadingComprehension::query()->create([
            'language_id' => $languageId,
            'knowledge_item_id' => KnowledgeItem::query()->create()->id,
            'title' => $validated['title'],
            'content' => $validated['content'],
        ]);

        return Response::text("Created reading comprehension [{$readingComprehension->id}] \"{$readingComprehension->title}\".");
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
                ->description('ISO code of the language this text is written in, e.g. "en".')
                ->required(),
            'title' => $schema->string()
                ->description('Title of the text.')
                ->required(),
            'content' => $schema->string()
                ->description('Full body of the text.')
                ->required(),
        ];
    }
}
