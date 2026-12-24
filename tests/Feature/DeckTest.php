<?php

use App\Models\Deck;
use App\Models\Language;
use App\Models\User;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('decks.index'));
    $response->assertRedirect(route('login'));
});

test('authenticated users can view their decks', function () {
    $user = User::factory()->create();
    Deck::factory()->for($user)->create(['name' => 'Animals']);

    $response = $this->actingAs($user)->get(route('decks.index'));

    $response->assertOk();
});

test('a deck can be created', function () {
    $user = User::factory()->create();
    $english = Language::factory()->create();
    $hungarian = Language::factory()->create();

    $response = $this
        ->actingAs($user)
        ->post(route('decks.store'), [
            'name' => 'Animals',
            'front_language_id' => $english->id,
            'back_language_id' => $hungarian->id,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('decks.index'));

    $this->assertDatabaseHas('decks', [
        'user_id' => $user->id,
        'name' => 'Animals',
        'front_language_id' => $english->id,
        'back_language_id' => $hungarian->id,
    ]);
});

test('a deck\'s front and back language must differ', function () {
    $user = User::factory()->create();
    $english = Language::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from(route('decks.create'))
        ->post(route('decks.store'), [
            'name' => 'Animals',
            'front_language_id' => $english->id,
            'back_language_id' => $english->id,
        ]);

    $response
        ->assertSessionHasErrors('back_language_id')
        ->assertRedirect(route('decks.create'));
});

test('a deck can be updated by its owner', function () {
    $user = User::factory()->create();
    $english = Language::factory()->create();
    $hungarian = Language::factory()->create();
    $deck = Deck::factory()->for($user)->create([
        'name' => 'Animals',
        'front_language_id' => $english->id,
        'back_language_id' => $hungarian->id,
    ]);

    $response = $this
        ->actingAs($user)
        ->put(route('decks.update', $deck), [
            'name' => 'Wild animals',
            'front_language_id' => $english->id,
            'back_language_id' => $hungarian->id,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('decks.index'));

    expect($deck->refresh()->name)->toBe('Wild animals');
});

test('a user cannot update another user\'s deck', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $deck = Deck::factory()->for($owner)->create();

    $response = $this
        ->actingAs($other)
        ->put(route('decks.update', $deck), [
            'name' => 'Hijacked',
            'front_language_id' => $deck->front_language_id,
            'back_language_id' => $deck->back_language_id,
        ]);

    $response->assertForbidden();
});

test('a deck can be deleted by its owner', function () {
    $user = User::factory()->create();
    $deck = Deck::factory()->for($user)->create();

    $response = $this
        ->actingAs($user)
        ->delete(route('decks.destroy', $deck));

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('decks.index'));

    expect($deck->fresh())->toBeNull();
});

test('a user cannot delete another user\'s deck', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $deck = Deck::factory()->for($owner)->create();

    $response = $this
        ->actingAs($other)
        ->delete(route('decks.destroy', $deck));

    $response->assertForbidden();
    expect($deck->fresh())->not->toBeNull();
});
