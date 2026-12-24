<?php

namespace App\Mcp\Tools;

use App\Models\Card;
use App\Models\User;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Fetches a single flashcard belonging to a user.')]
class GetCardTool extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response|ResponseFactory
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', Rule::exists(User::class, 'id')],
            'id' => ['required', 'integer'],
        ]);

        $card = Card::query()
            ->where('user_id', $validated['user_id'])
            ->where('id', $validated['id'])
            ->with('decks:id,name')
            ->first();

        if (! $card) {
            return Response::error("Card [{$validated['id']}] not found for user [{$validated['user_id']}].");
        }

        return Response::structured([
            'id' => $card->id,
            'front' => $card->front,
            'back' => $card->back,
            'decks' => $card->decks->pluck('name')->all(),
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
            'user_id' => $schema->integer()
                ->description('The id of the user who owns the card.')
                ->required(),
            'id' => $schema->integer()
                ->description('The id of the card to fetch.')
                ->required(),
        ];
    }
}
