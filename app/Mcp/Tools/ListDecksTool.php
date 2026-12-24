<?php

namespace App\Mcp\Tools;

use App\Models\Deck;
use App\Models\User;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description("Lists a user's flashcard decks.")]
class ListDecksTool extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response|ResponseFactory
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', Rule::exists(User::class, 'id')],
        ]);

        $decks = Deck::query()
            ->where('user_id', $validated['user_id'])
            ->withCount('cards')
            ->with(['frontLanguage:id,code', 'backLanguage:id,code'])
            ->orderBy('name')
            ->get()
            ->map(fn (Deck $deck) => [
                'id' => $deck->id,
                'name' => $deck->name,
                'front_language' => $deck->frontLanguage?->code,
                'back_language' => $deck->backLanguage?->code,
                'cards_count' => $deck->cards_count,
            ])
            ->all();

        return Response::structured(['decks' => $decks]);
    }

    /**
     * Get the tool's input schema.
     *
     * @return array<string, mixed>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'user_id' => $schema->integer()
                ->description('The id of the user whose decks to list.')
                ->required(),
        ];
    }
}
