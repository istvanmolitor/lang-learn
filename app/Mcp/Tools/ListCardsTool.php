<?php

namespace App\Mcp\Tools;

use App\Models\Card;
use App\Models\Deck;
use App\Models\User;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description("Lists a user's flashcards, optionally filtered to a single deck.")]
class ListCardsTool extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response|ResponseFactory
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', Rule::exists(User::class, 'id')],
            'deck_id' => ['nullable', 'integer', Rule::exists(Deck::class, 'id')->where('user_id', $request->get('user_id'))],
        ]);

        $cards = Card::query()
            ->where('user_id', $validated['user_id'])
            ->when(
                $validated['deck_id'] ?? null,
                fn ($query, int $deckId) => $query->whereHas('decks', fn ($q) => $q->where('decks.id', $deckId)),
            )
            ->with('decks:id,name')
            ->orderBy('front')
            ->get()
            ->map(fn (Card $card) => [
                'id' => $card->id,
                'front' => $card->front,
                'back' => $card->back,
                'decks' => $card->decks->pluck('name')->all(),
            ])
            ->all();

        return Response::structured(['cards' => $cards]);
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
                ->description('The id of the user whose cards to list.')
                ->required(),
            'deck_id' => $schema->integer()
                ->description('Only list cards belonging to this deck.'),
        ];
    }
}
