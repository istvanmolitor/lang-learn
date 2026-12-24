<?php

namespace App\Mcp\Tools;

use App\Models\Deck;
use App\Models\User;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description("Deletes a user's deck by id. The cards it contains are not deleted, only detached from it.")]
class DeleteDeckTool extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', Rule::exists(User::class, 'id')],
            'id' => ['required', 'integer'],
        ]);

        $deck = Deck::query()
            ->where('user_id', $validated['user_id'])
            ->where('id', $validated['id'])
            ->first();

        if (! $deck) {
            return Response::error("Deck [{$validated['id']}] not found for user [{$validated['user_id']}].");
        }

        $deck->delete();

        return Response::text("Deleted deck [{$validated['id']}].");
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
                ->description('The id of the deck to delete.')
                ->required(),
        ];
    }
}
