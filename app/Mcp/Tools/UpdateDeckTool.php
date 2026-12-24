<?php

namespace App\Mcp\Tools;

use App\Models\Deck;
use App\Models\Language;
use App\Models\User;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description("Updates a user's deck, identified by its id. Only the supplied fields are changed; omitted fields are left as-is.")]
class UpdateDeckTool extends Tool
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

        $deck = Deck::query()
            ->where('user_id', $request->get('user_id'))
            ->where('id', $request->get('id'))
            ->first();

        if (! $deck) {
            return Response::error("Deck [{$request->get('id')}] not found for user [{$request->get('user_id')}].");
        }

        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'front_language' => ['sometimes', 'string', Rule::exists(Language::class, 'code')],
            'back_language' => ['sometimes', 'string', Rule::exists(Language::class, 'code')],
        ]);

        $attributes = Arr::only($validated, ['name']);

        if (array_key_exists('front_language', $validated)) {
            $attributes['front_language_id'] = Language::query()->where('code', $validated['front_language'])->value('id');
        }

        if (array_key_exists('back_language', $validated)) {
            $attributes['back_language_id'] = Language::query()->where('code', $validated['back_language'])->value('id');
        }

        if ($attributes !== []) {
            $deck->update($attributes);
        }

        return Response::text("Updated deck [{$deck->id}].");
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
                ->description('The id of the deck to update.')
                ->required(),
            'name' => $schema->string()
                ->description('Name of the deck.'),
            'front_language' => $schema->string()
                ->description('ISO code of the language shown on the front of each card, e.g. "en".'),
            'back_language' => $schema->string()
                ->description('ISO code of the language shown on the back of each card, e.g. "hu".'),
        ];
    }
}
