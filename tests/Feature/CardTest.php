<?php

use App\Models\Card;
use App\Models\Deck;
use App\Models\User;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('cards.index'));
    $response->assertRedirect(route('login'));
});

test('authenticated users can view their cards', function () {
    $user = User::factory()->create();
    Card::factory()->for($user)->create(['front' => 'dog', 'back' => 'kutya']);

    $response = $this->actingAs($user)->get(route('cards.index'));

    $response->assertOk();
});

test('a card can be created', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->post(route('cards.store'), ['front' => 'dog', 'back' => 'kutya']);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('cards.index'));

    $this->assertDatabaseHas('cards', [
        'user_id' => $user->id,
        'front' => 'dog',
        'back' => 'kutya',
    ]);
});

test('a card can be assigned to multiple decks owned by the user', function () {
    $user = User::factory()->create();
    $animals = Deck::factory()->for($user)->create();
    $verbs = Deck::factory()->for($user)->create();

    $response = $this
        ->actingAs($user)
        ->post(route('cards.store'), [
            'front' => 'dog',
            'back' => 'kutya',
            'deck_ids' => [$animals->id, $verbs->id],
        ]);

    $response->assertSessionHasNoErrors();

    $card = Card::query()->where('front', 'dog')->firstOrFail();
    expect($card->decks()->pluck('decks.id')->sort()->values()->all())
        ->toBe([$animals->id, $verbs->id]);
});

test('a card cannot be assigned to another user\'s deck', function () {
    $user = User::factory()->create();
    $otherDeck = Deck::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from(route('cards.create'))
        ->post(route('cards.store'), [
            'front' => 'dog',
            'back' => 'kutya',
            'deck_ids' => [$otherDeck->id],
        ]);

    $response
        ->assertSessionHasErrors('deck_ids.0')
        ->assertRedirect(route('cards.create'));
});

test('a card can be updated by its owner', function () {
    $user = User::factory()->create();
    $card = Card::factory()->for($user)->create(['front' => 'dog', 'back' => 'kutya']);
    $deck = Deck::factory()->for($user)->create();

    $response = $this
        ->actingAs($user)
        ->put(route('cards.update', $card), [
            'front' => 'cat',
            'back' => 'macska',
            'deck_ids' => [$deck->id],
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('cards.index'));

    $card->refresh();
    expect($card->front)->toBe('cat');
    expect($card->decks()->pluck('decks.id')->all())->toBe([$deck->id]);
});

test('a user cannot update another user\'s card', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $card = Card::factory()->for($owner)->create();

    $response = $this
        ->actingAs($other)
        ->put(route('cards.update', $card), ['front' => 'cat', 'back' => 'macska']);

    $response->assertForbidden();
});

test('a card can be deleted by its owner', function () {
    $user = User::factory()->create();
    $card = Card::factory()->for($user)->create();

    $response = $this
        ->actingAs($user)
        ->delete(route('cards.destroy', $card));

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('cards.index'));

    expect($card->fresh())->toBeNull();
});

test('a user cannot delete another user\'s card', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $card = Card::factory()->for($owner)->create();

    $response = $this
        ->actingAs($other)
        ->delete(route('cards.destroy', $card));

    $response->assertForbidden();
    expect($card->fresh())->not->toBeNull();
});

test('deleting a deck does not delete its cards', function () {
    $user = User::factory()->create();
    $deck = Deck::factory()->for($user)->create();
    $card = Card::factory()->for($user)->create();
    $card->decks()->attach($deck);

    $this->actingAs($user)->delete(route('decks.destroy', $deck));

    expect($card->fresh())->not->toBeNull();
});
