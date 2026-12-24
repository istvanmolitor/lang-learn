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

#[Description('Fetches a single deck belonging to a user, including its cards.')]
class GetDeckTool extends Tool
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

        $deck = Deck::query()
            ->where('user_id', $validated['user_id'])
            ->where('id', $validated['id'])
            ->with(['frontLanguage:id,code', 'backLanguage:id,code', 'cards:id,front,back'])
            ->first();

        if (! $deck) {
            return Response::error("Deck [{$validated['id']}] not found for user [{$validated['user_id']}].");
        }

        return Response::structured([
            'id' => $deck->id,
            'name' => $deck->name,
            'front_language' => $deck->frontLanguage?->code,
            'back_language' => $deck->backLanguage?->code,
            'cards' => $deck->cards->map(fn ($card) => [
                'id' => $card->id,
                'front' => $card->front,
                'back' => $card->back,
            ])->all(),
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
                ->description('The id of the user who owns the deck.')
                ->required(),
            'id' => $schema->integer()
                ->description('The id of the deck to fetch.')
                ->required(),
        ];
    }
}
