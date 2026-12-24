<?php

use App\Models\KnowledgeItem;
use App\Models\Question;
use App\Models\User;

test('a non-admin user cannot create a question', function () {
    $user = User::factory()->create();
    $knowledgeItem = KnowledgeItem::factory()->create();

    $response = $this
        ->actingAs($user)
        ->post(route('knowledge-items.questions.store', $knowledgeItem), [
            'type' => 'free_text',
            'question' => 'What did Mary buy?',
            'correct_answer' => 'vegetables',
        ]);

    $response->assertForbidden();
    $this->assertDatabaseMissing('questions', ['knowledge_item_id' => $knowledgeItem->id]);
});

test('a multiple choice question can be created with options', function () {
    $user = User::factory()->admin()->create();
    $knowledgeItem = KnowledgeItem::factory()->create();

    $response = $this
        ->actingAs($user)
        ->post(route('knowledge-items.questions.store', $knowledgeItem), [
            'type' => 'multiple_choice',
            'question' => 'What did Mary buy?',
            'options' => [
                ['text' => 'Vegetables', 'is_correct' => true],
                ['text' => 'Books', 'is_correct' => false],
            ],
        ]);

    $response->assertSessionHasNoErrors();

    $question = Question::query()->where('knowledge_item_id', $knowledgeItem->id)->firstOrFail();
    expect($question->type)->toBe('multiple_choice')
        ->and($question->options)->toHaveCount(2)
        ->and($question->options->firstWhere('is_correct', true)->text)->toBe('Vegetables');
});

test('a multiple choice question requires at least one correct option', function () {
    $user = User::factory()->admin()->create();
    $knowledgeItem = KnowledgeItem::factory()->create();

    $response = $this
        ->actingAs($user)
        ->post(route('knowledge-items.questions.store', $knowledgeItem), [
            'type' => 'multiple_choice',
            'question' => 'What did Mary buy?',
            'options' => [
                ['text' => 'Vegetables', 'is_correct' => false],
                ['text' => 'Books', 'is_correct' => false],
            ],
        ]);

    $response->assertSessionHasErrors('options');
});

test('a free text question requires a correct answer', function () {
    $user = User::factory()->admin()->create();
    $knowledgeItem = KnowledgeItem::factory()->create();

    $response = $this
        ->actingAs($user)
        ->post(route('knowledge-items.questions.store', $knowledgeItem), [
            'type' => 'free_text',
            'question' => 'What did Mary buy?',
        ]);

    $response->assertSessionHasErrors('correct_answer');
});

test('a free text question can be created', function () {
    $user = User::factory()->admin()->create();
    $knowledgeItem = KnowledgeItem::factory()->create();

    $response = $this
        ->actingAs($user)
        ->post(route('knowledge-items.questions.store', $knowledgeItem), [
            'type' => 'free_text',
            'question' => 'What did Mary buy?',
            'correct_answer' => 'vegetables',
        ]);

    $response->assertSessionHasNoErrors();

    $question = Question::query()->where('knowledge_item_id', $knowledgeItem->id)->firstOrFail();
    expect($question->correct_answer)->toBe('vegetables')
        ->and($question->options)->toHaveCount(0);
});

test('a non-admin user cannot update a question', function () {
    $user = User::factory()->create();
    $question = Question::factory()->multipleChoice()->create(['question' => 'Old question?']);
    $question->options()->createMany([
        ['text' => 'Old option', 'is_correct' => true],
    ]);

    $response = $this
        ->actingAs($user)
        ->put(route('questions.update', $question), [
            'type' => 'multiple_choice',
            'question' => 'Updated question?',
            'options' => [
                ['text' => 'New option', 'is_correct' => true],
                ['text' => 'Other option', 'is_correct' => false],
            ],
        ]);

    $response->assertForbidden();
    expect($question->refresh()->question)->toBe('Old question?');
});

test('a question can be updated, replacing its options', function () {
    $user = User::factory()->admin()->create();
    $question = Question::factory()->multipleChoice()->create();
    $question->options()->createMany([
        ['text' => 'Old option', 'is_correct' => true],
    ]);

    $response = $this
        ->actingAs($user)
        ->put(route('questions.update', $question), [
            'type' => 'multiple_choice',
            'question' => 'Updated question?',
            'options' => [
                ['text' => 'New option', 'is_correct' => true],
                ['text' => 'Other option', 'is_correct' => false],
            ],
        ]);

    $response->assertSessionHasNoErrors();

    $question->refresh();
    expect($question->question)->toBe('Updated question?')
        ->and($question->options)->toHaveCount(2)
        ->and($question->options->pluck('text')->all())->toBe(['New option', 'Other option']);
});

test('a non-admin user cannot delete a question', function () {
    $user = User::factory()->create();
    $question = Question::factory()->create();

    $response = $this
        ->actingAs($user)
        ->delete(route('questions.destroy', $question));

    $response->assertForbidden();
    $this->assertModelExists($question);
});

test('a question can be deleted', function () {
    $user = User::factory()->admin()->create();
    $question = Question::factory()->create();

    $response = $this
        ->actingAs($user)
        ->delete(route('questions.destroy', $question));

    $response->assertSessionHasNoErrors();

    $this->assertModelMissing($question);
});
