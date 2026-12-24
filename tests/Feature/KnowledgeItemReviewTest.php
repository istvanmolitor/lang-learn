<?php

use App\Models\Card;
use App\Models\KnowledgeItem;
use App\Models\Lesson;
use App\Models\User;

test('rating a card logs a review against its knowledge item', function () {
    $user = User::factory()->create();
    $card = Card::factory()->for($user)->create();

    expect($card->knowledge_item_id)->not->toBeNull();

    $response = $this
        ->actingAs($user)
        ->post(route('cards.reviews.store', $card), ['difficulty' => 'good']);

    $response->assertCreated();

    $this->assertDatabaseHas('knowledge_item_reviews', [
        'knowledge_item_id' => $card->knowledge_item_id,
        'user_id' => $user->id,
        'difficulty' => 'good',
    ]);
});

test('rating a card does not create an extra knowledge item', function () {
    $user = User::factory()->create();
    $knowledgeItem = KnowledgeItem::factory()->create();
    $card = Card::factory()->for($user)->create(['knowledge_item_id' => $knowledgeItem->id]);

    $this
        ->actingAs($user)
        ->post(route('cards.reviews.store', $card), ['difficulty' => 'hard']);

    expect($card->fresh()->knowledge_item_id)->toBe($knowledgeItem->id);
    expect(KnowledgeItem::count())->toBe(1);
});

test('a user cannot rate another user\'s card', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $card = Card::factory()->for($owner)->create();

    $response = $this
        ->actingAs($other)
        ->post(route('cards.reviews.store', $card), ['difficulty' => 'good']);

    $response->assertForbidden();
});

test('a card review requires a valid difficulty', function () {
    $user = User::factory()->create();
    $card = Card::factory()->for($user)->create();

    $response = $this
        ->actingAs($user)
        ->post(route('cards.reviews.store', $card), ['difficulty' => 'impossible']);

    $response->assertSessionHasErrors('difficulty');
});

test('rating a lesson logs a review against its knowledge item', function () {
    $user = User::factory()->create();
    $lesson = Lesson::factory()->create();

    expect($lesson->knowledge_item_id)->not->toBeNull();

    $response = $this
        ->actingAs($user)
        ->post(route('lessons.reviews.store', $lesson), ['difficulty' => 'easy']);

    $response->assertCreated();

    $this->assertDatabaseHas('knowledge_item_reviews', [
        'knowledge_item_id' => $lesson->knowledge_item_id,
        'user_id' => $user->id,
        'difficulty' => 'easy',
    ]);
});

test('guests cannot log a review', function () {
    $card = Card::factory()->create();

    $response = $this->post(route('cards.reviews.store', $card), ['difficulty' => 'good']);

    $response->assertRedirect(route('login'));
});
