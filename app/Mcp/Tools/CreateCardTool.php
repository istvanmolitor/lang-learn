<?php

namespace App\Mcp\Tools;

use App\Models\Deck;
use App\Models\KnowledgeItem;
use App\Models\User;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Creates a new flashcard for a user, optionally placing it into one or more of their decks.')]
class CreateCardTool extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', Rule::exists(User::class, 'id')],
            'front' => ['required', 'string', 'max:255'],
            'back' => ['required', 'string', 'max:255'],
            'deck_ids' => ['array'],
            'deck_ids.*' => ['integer', Rule::exists(Deck::class, 'id')->where('user_id', $request->get('user_id'))],
        ]);

        $user = User::query()->where('id', $validated['user_id'])->firstOrFail();

        $card = $user->cards()->create([
            'knowledge_item_id' => KnowledgeItem::query()->create()->id,
            'front' => $validated['front'],
            'back' => $validated['back'],
        ]);

        $card->decks()->sync($validated['deck_ids'] ?? []);

        return Response::text("Created card [{$card->id}].");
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
                ->description('The id of the user who will own the card.')
                ->required(),
            'front' => $schema->string()
                ->description('Text shown on the front of the card.')
                ->required(),
            'back' => $schema->string()
                ->description('Text shown on the back of the card.')
                ->required(),
            'deck_ids' => $schema->array()
                ->items($schema->integer())
                ->description("Ids of the user's decks to place this card into.")
                ->default([]),
        ];
    }
}
