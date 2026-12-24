<?php

namespace App\Mcp\Tools;

use App\Models\Language;
use App\Models\User;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Creates a new flashcard deck for a user.')]
class CreateDeckTool extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', Rule::exists(User::class, 'id')],
            'name' => ['required', 'string', 'max:255'],
            'front_language' => ['required', 'string', Rule::exists(Language::class, 'code')],
            'back_language' => ['required', 'string', 'different:front_language', Rule::exists(Language::class, 'code')],
        ]);

        $user = User::query()->where('id', $validated['user_id'])->firstOrFail();

        $deck = $user->decks()->create([
            'name' => $validated['name'],
            'front_language_id' => Language::query()->where('code', $validated['front_language'])->value('id'),
            'back_language_id' => Language::query()->where('code', $validated['back_language'])->value('id'),
        ]);

        return Response::text("Created deck [{$deck->id}] \"{$deck->name}\".");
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
                ->description('The id of the user who will own the deck.')
                ->required(),
            'name' => $schema->string()
                ->description('Name of the deck.')
                ->required(),
            'front_language' => $schema->string()
                ->description('ISO code of the language shown on the front of each card, e.g. "en".')
                ->required(),
            'back_language' => $schema->string()
                ->description('ISO code of the language shown on the back of each card, e.g. "hu".')
                ->required(),
        ];
    }
}
