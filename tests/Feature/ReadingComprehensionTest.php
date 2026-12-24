<?php

use App\Models\Language;
use App\Models\Question;
use App\Models\ReadingComprehension;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('reading-comprehensions.index'));
    $response->assertRedirect(route('login'));
});

test('authenticated users can view the reading comprehension list', function () {
    $user = User::factory()->create();
    ReadingComprehension::factory()->create();

    $response = $this->actingAs($user)->get(route('reading-comprehensions.index'));

    $response->assertOk();
});

test('authenticated users can view a reading comprehension text', function () {
    $user = User::factory()->create();
    $readingComprehension = ReadingComprehension::factory()->create();

    $response = $this->actingAs($user)->get(route('reading-comprehensions.show', $readingComprehension));

    $response->assertOk();
});

test('a non-admin viewing a reading comprehension text does not receive question answers', function () {
    $user = User::factory()->create();
    $readingComprehension = ReadingComprehension::factory()->create();
    $question = Question::factory()->freeText()->create(['knowledge_item_id' => $readingComprehension->knowledge_item_id]);

    $response = $this->actingAs($user)->get(route('reading-comprehensions.show', $readingComprehension));

    $response
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('readingComprehension.knowledge_item.questions.0.question', $question->question)
            ->missing('readingComprehension.knowledge_item.questions.0.correct_answer')
        );
});

test('an admin viewing a reading comprehension text receives question answers', function () {
    $user = User::factory()->admin()->create();
    $readingComprehension = ReadingComprehension::factory()->create();
    $question = Question::factory()->freeText()->create(['knowledge_item_id' => $readingComprehension->knowledge_item_id]);

    $response = $this->actingAs($user)->get(route('reading-comprehensions.show', $readingComprehension));

    $response
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('readingComprehension.knowledge_item.questions.0.correct_answer', $question->correct_answer)
        );
});

test('a reading comprehension test page does not leak question answers', function () {
    $user = User::factory()->create();
    $readingComprehension = ReadingComprehension::factory()->create();
    $question = Question::factory()->freeText()->create(['knowledge_item_id' => $readingComprehension->knowledge_item_id]);

    $response = $this->actingAs($user)->get(route('reading-comprehensions.test', $readingComprehension));

    $response
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('questions.0.question', $question->question)
            ->missing('questions.0.correct_answer')
        );
});

test('a non-admin user cannot create a reading comprehension text', function () {
    $user = User::factory()->create();
    $language = Language::factory()->create();

    $response = $this
        ->actingAs($user)
        ->post(route('reading-comprehensions.store'), [
            'language_id' => $language->id,
            'title' => 'A trip to the market',
            'content' => 'Mary went to the market to buy some vegetables.',
        ]);

    $response->assertForbidden();
    $this->assertDatabaseMissing('reading_comprehensions', ['title' => 'A trip to the market']);
});

test('a reading comprehension text can be created', function () {
    $user = User::factory()->admin()->create();
    $language = Language::factory()->create();

    $response = $this
        ->actingAs($user)
        ->post(route('reading-comprehensions.store'), [
            'language_id' => $language->id,
            'title' => 'A trip to the market',
            'content' => 'Mary went to the market to buy some vegetables.',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('reading-comprehensions.index'));

    $this->assertDatabaseHas('reading_comprehensions', [
        'language_id' => $language->id,
        'title' => 'A trip to the market',
    ]);

    $readingComprehension = ReadingComprehension::query()->where('title', 'A trip to the market')->firstOrFail();
    expect($readingComprehension->knowledge_item_id)->not->toBeNull();
});

test('a non-admin user cannot update a reading comprehension text', function () {
    $user = User::factory()->create();
    $readingComprehension = ReadingComprehension::factory()->create(['title' => 'Old title']);
    $language = Language::factory()->create();

    $response = $this
        ->actingAs($user)
        ->put(route('reading-comprehensions.update', $readingComprehension), [
            'language_id' => $language->id,
            'title' => 'Updated title',
            'content' => 'Updated content.',
        ]);

    $response->assertForbidden();
    expect($readingComprehension->refresh()->title)->toBe('Old title');
});

test('a reading comprehension text can be updated', function () {
    $user = User::factory()->admin()->create();
    $readingComprehension = ReadingComprehension::factory()->create();
    $language = Language::factory()->create();

    $response = $this
        ->actingAs($user)
        ->put(route('reading-comprehensions.update', $readingComprehension), [
            'language_id' => $language->id,
            'title' => 'Updated title',
            'content' => 'Updated content.',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('reading-comprehensions.index'));

    expect($readingComprehension->refresh()->title)->toBe('Updated title');
});

test('a non-admin user cannot delete a reading comprehension text', function () {
    $user = User::factory()->create();
    $readingComprehension = ReadingComprehension::factory()->create();

    $response = $this
        ->actingAs($user)
        ->delete(route('reading-comprehensions.destroy', $readingComprehension));

    $response->assertForbidden();
    $this->assertModelExists($readingComprehension);
});

test('a reading comprehension text can be deleted', function () {
    $user = User::factory()->admin()->create();
    $readingComprehension = ReadingComprehension::factory()->create();

    $response = $this
        ->actingAs($user)
        ->delete(route('reading-comprehensions.destroy', $readingComprehension));

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('reading-comprehensions.index'));

    $this->assertModelMissing($readingComprehension);
});

test('a reading comprehension language_id must reference an existing language', function () {
    $user = User::factory()->admin()->create();

    $response = $this
        ->actingAs($user)
        ->from(route('reading-comprehensions.create'))
        ->post(route('reading-comprehensions.store'), [
            'language_id' => 999999,
            'title' => 'Invalid',
            'content' => 'Content.',
        ]);

    $response->assertSessionHasErrors('language_id');
});
