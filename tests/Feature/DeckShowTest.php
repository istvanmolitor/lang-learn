<?php

use App\Models\Card;
use App\Models\Deck;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to the login page', function () {
    $deck = Deck::factory()->create();

    $response = $this->get(route('decks.show', $deck));
    $response->assertRedirect(route('login'));
});

test('an owner can view their deck with its cards', function () {
    $user = User::factory()->create();
    $deck = Deck::factory()->for($user)->create();
    $card = Card::factory()->for($user)->create(['front' => 'dog', 'back' => 'kutya']);
    $card->decks()->attach($deck);

    $response = $this
        ->actingAs($user)
        ->get(route('decks.show', $deck))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('deck.id', $deck->id)
            ->where('cards.0.front', 'dog')
        );
});

test('a user cannot view another user\'s deck', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $deck = Deck::factory()->for($owner)->create();

    $response = $this
        ->actingAs($other)
        ->get(route('decks.show', $deck));

    $response->assertForbidden();
});
