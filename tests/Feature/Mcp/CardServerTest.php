<?php

use App\Mcp\Servers\CardServer;
use App\Mcp\Tools\CreateCardTool;
use App\Mcp\Tools\DeleteCardTool;
use App\Mcp\Tools\GetCardTool;
use App\Mcp\Tools\ListCardsTool;
use App\Mcp\Tools\UpdateCardTool;
use App\Models\Card;
use App\Models\Deck;
use App\Models\User;

test('the card tools are registered', function () {
    CardServer::tools()->assertRegistered([
        ListCardsTool::class,
        GetCardTool::class,
        CreateCardTool::class,
        UpdateCardTool::class,
        DeleteCardTool::class,
    ]);
});

test('listing cards only returns the given user\'s cards', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    Card::factory()->for($user)->create();
    Card::factory()->for($otherUser)->create();

    CardServer::tool(ListCardsTool::class, ['user_id' => $user->id])
        ->assertOk()
        ->assertStructuredContentCount(1, 'cards');
});

test('listing cards can be filtered to a single deck', function () {
    $user = User::factory()->create();
    $deck = Deck::factory()->for($user)->create();
    $cardInDeck = Card::factory()->for($user)->create();
    $cardInDeck->decks()->attach($deck);
    Card::factory()->for($user)->create();

    CardServer::tool(ListCardsTool::class, ['user_id' => $user->id, 'deck_id' => $deck->id])
        ->assertOk()
        ->assertStructuredContentCount(1, 'cards');
});

test('a card can be fetched', function () {
    $user = User::factory()->create();
    $card = Card::factory()->for($user)->create(['front' => 'dog', 'back' => 'kutya']);

    CardServer::tool(GetCardTool::class, ['user_id' => $user->id, 'id' => $card->id])
        ->assertOk()
        ->assertStructuredContentPaths(['front' => 'dog', 'back' => 'kutya']);
});

test('fetching another user\'s card returns an error', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $card = Card::factory()->for($owner)->create();

    CardServer::tool(GetCardTool::class, ['user_id' => $otherUser->id, 'id' => $card->id])
        ->assertHasErrors()
        ->assertSee('not found');
});

test('a card can be created and placed into decks', function () {
    $user = User::factory()->create();
    $deck = Deck::factory()->for($user)->create();

    CardServer::tool(CreateCardTool::class, [
        'user_id' => $user->id,
        'front' => 'dog',
        'back' => 'kutya',
        'deck_ids' => [$deck->id],
    ])->assertOk();

    $card = Card::query()->where('user_id', $user->id)->firstOrFail();
    expect($card->decks()->pluck('decks.id')->all())->toBe([$deck->id]);
});

test('creating a card with another user\'s deck id fails validation', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $otherDeck = Deck::factory()->for($otherUser)->create();

    CardServer::tool(CreateCardTool::class, [
        'user_id' => $user->id,
        'front' => 'dog',
        'back' => 'kutya',
        'deck_ids' => [$otherDeck->id],
    ])->assertHasErrors();
});

test('a card can be partially updated', function () {
    $user = User::factory()->create();
    $card = Card::factory()->for($user)->create(['front' => 'dog', 'back' => 'kutya']);

    CardServer::tool(UpdateCardTool::class, [
        'user_id' => $user->id,
        'id' => $card->id,
        'back' => 'eb',
    ])->assertOk();

    $card->refresh();
    expect($card->back)->toBe('eb');
    expect($card->front)->toBe('dog');
});

test('updating another user\'s card returns an error', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $card = Card::factory()->for($owner)->create();

    CardServer::tool(UpdateCardTool::class, [
        'user_id' => $otherUser->id,
        'id' => $card->id,
        'back' => 'eb',
    ])->assertHasErrors()->assertSee('not found');
});

test('a card can be deleted', function () {
    $user = User::factory()->create();
    $card = Card::factory()->for($user)->create();

    CardServer::tool(DeleteCardTool::class, ['user_id' => $user->id, 'id' => $card->id])->assertOk();

    expect($card->fresh())->toBeNull();
});

test('deleting another user\'s card returns an error', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $card = Card::factory()->for($owner)->create();

    CardServer::tool(DeleteCardTool::class, ['user_id' => $otherUser->id, 'id' => $card->id])
        ->assertHasErrors()
        ->assertSee('not found');

    expect($card->fresh())->not->toBeNull();
});
