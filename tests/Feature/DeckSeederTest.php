<?php

use App\Models\User;
use Database\Seeders\DeckSeeder;
use Database\Seeders\LanguageSeeder;

test('deck csv files are seeded for every existing user', function () {
    $this->seed(LanguageSeeder::class);
    $user = User::factory()->create();

    $this->seed(DeckSeeder::class);

    $deck = $user->decks()->where('name', 'Animals')->firstOrFail();

    expect($deck->frontLanguage->code)->toBe('en')
        ->and($deck->backLanguage->code)->toBe('hu');

    $card = $user->cards()->where('front', 'dog')->firstOrFail();
    expect($card->back)->toBe('kutya')
        ->and($deck->cards()->pluck('cards.id')->contains($card->id))->toBeTrue();
});

test('each user gets their own copy of the seeded cards', function () {
    $this->seed(LanguageSeeder::class);
    $userA = User::factory()->create();
    $userB = User::factory()->create();

    $this->seed(DeckSeeder::class);

    $cardA = $userA->cards()->where('front', 'dog')->firstOrFail();
    $cardB = $userB->cards()->where('front', 'dog')->firstOrFail();

    expect($cardA->id)->not->toBe($cardB->id);
});

test('re-seeding decks is idempotent', function () {
    $this->seed(LanguageSeeder::class);
    $user = User::factory()->create();

    $this->seed(DeckSeeder::class);
    $this->seed(DeckSeeder::class);

    expect($user->decks()->count())->toBe(3)
        ->and($user->cards()->where('front', 'dog')->count())->toBe(1);
});
