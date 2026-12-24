<?php

namespace App\Mcp\Tools;

use App\Models\Card;
use App\Models\Deck;
use App\Models\User;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description("Updates a user's flashcard, identified by its id. Only the supplied fields are changed; supplying deck_ids replaces the full set of decks it belongs to.")]
class UpdateCardTool extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $request->validate([
            'user_id' => ['required', 'integer', Rule::exists(User::class, 'id')],
            'id' => ['required', 'integer'],
        ]);

        $card = Card::query()
            ->where('user_id', $request->get('user_id'))
            ->where('id', $request->get('id'))
            ->first();

        if (! $card) {
            return Response::error("Card [{$request->get('id')}] not found for user [{$request->get('user_id')}].");
        }

        $validated = $request->validate([
            'front' => ['sometimes', 'string', 'max:255'],
            'back' => ['sometimes', 'string', 'max:255'],
            'deck_ids' => ['sometimes', 'array'],
            'deck_ids.*' => ['integer', Rule::exists(Deck::class, 'id')->where('user_id', $request->get('user_id'))],
        ]);

        $attributes = Arr::only($validated, ['front', 'back']);

        if ($attributes !== []) {
            $card->update($attributes);
        }

        if (array_key_exists('deck_ids', $validated)) {
            $card->decks()->sync($validated['deck_ids']);
        }

        return Response::text("Updated card [{$card->id}].");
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
                ->description('The id of the user who owns the card.')
                ->required(),
            'id' => $schema->integer()
                ->description('The id of the card to update.')
                ->required(),
            'front' => $schema->string()
                ->description('Text shown on the front of the card.'),
            'back' => $schema->string()
                ->description('Text shown on the back of the card.'),
            'deck_ids' => $schema->array()
                ->items($schema->integer())
                ->description("Replaces the full set of the user's decks this card belongs to."),
        ];
    }
}
