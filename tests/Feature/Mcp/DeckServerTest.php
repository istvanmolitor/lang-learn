<?php

use App\Mcp\Servers\DeckServer;
use App\Mcp\Tools\CreateDeckTool;
use App\Mcp\Tools\DeleteDeckTool;
use App\Mcp\Tools\GetDeckTool;
use App\Mcp\Tools\ListDecksTool;
use App\Mcp\Tools\UpdateDeckTool;
use App\Models\Deck;
use App\Models\Language;
use App\Models\User;

test('the deck tools are registered', function () {
    DeckServer::tools()->assertRegistered([
        ListDecksTool::class,
        GetDeckTool::class,
        CreateDeckTool::class,
        UpdateDeckTool::class,
        DeleteDeckTool::class,
    ]);
});

test('listing decks only returns the given user\'s decks', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    Deck::factory()->for($user)->create();
    Deck::factory()->for($otherUser)->create();

    DeckServer::tool(ListDecksTool::class, ['user_id' => $user->id])
        ->assertOk()
        ->assertStructuredContentCount(1, 'decks');
});

test('a deck can be fetched with its cards', function () {
    $user = User::factory()->create();
    $deck = Deck::factory()->for($user)->create(['name' => 'Verbs']);

    DeckServer::tool(GetDeckTool::class, ['user_id' => $user->id, 'id' => $deck->id])
        ->assertOk()
        ->assertStructuredContentPaths(['name' => 'Verbs']);
});

test('fetching another user\'s deck returns an error', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $deck = Deck::factory()->for($owner)->create();

    DeckServer::tool(GetDeckTool::class, ['user_id' => $otherUser->id, 'id' => $deck->id])
        ->assertHasErrors()
        ->assertSee('not found');
});

test('a deck can be created', function () {
    $user = User::factory()->create();
    $front = Language::factory()->create(['code' => 'en']);
    $back = Language::factory()->create(['code' => 'hu']);

    DeckServer::tool(CreateDeckTool::class, [
        'user_id' => $user->id,
        'name' => 'Verbs',
        'front_language' => 'en',
        'back_language' => 'hu',
    ])->assertOk();

    $deck = Deck::query()->where('user_id', $user->id)->firstOrFail();
    expect($deck->name)->toBe('Verbs');
    expect($deck->front_language_id)->toBe($front->id);
    expect($deck->back_language_id)->toBe($back->id);
});

test('creating a deck with the same front and back language fails validation', function () {
    $user = User::factory()->create();
    Language::factory()->create(['code' => 'en']);

    DeckServer::tool(CreateDeckTool::class, [
        'user_id' => $user->id,
        'name' => 'Verbs',
        'front_language' => 'en',
        'back_language' => 'en',
    ])->assertHasErrors();
});

test('a deck can be partially updated', function () {
    $user = User::factory()->create();
    $deck = Deck::factory()->for($user)->create(['name' => 'Old name']);

    DeckServer::tool(UpdateDeckTool::class, [
        'user_id' => $user->id,
        'id' => $deck->id,
        'name' => 'New name',
    ])->assertOk();

    expect($deck->fresh()->name)->toBe('New name');
});

test('updating another user\'s deck returns an error', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $deck = Deck::factory()->for($owner)->create();

    DeckServer::tool(UpdateDeckTool::class, [
        'user_id' => $otherUser->id,
        'id' => $deck->id,
        'name' => 'New name',
    ])->assertHasErrors()->assertSee('not found');
});

test('a deck can be deleted', function () {
    $user = User::factory()->create();
    $deck = Deck::factory()->for($user)->create();

    DeckServer::tool(DeleteDeckTool::class, ['user_id' => $user->id, 'id' => $deck->id])->assertOk();

    expect($deck->fresh())->toBeNull();
});

test('deleting another user\'s deck returns an error', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $deck = Deck::factory()->for($owner)->create();

    DeckServer::tool(DeleteDeckTool::class, ['user_id' => $otherUser->id, 'id' => $deck->id])
        ->assertHasErrors()
        ->assertSee('not found');

    expect($deck->fresh())->not->toBeNull();
});
