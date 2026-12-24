<?php

use App\Models\KnowledgeItem;
use App\Models\Question;
use App\Models\User;

test('a correct multiple choice answer is graded as correct and reveals the correct option', function () {
    $user = User::factory()->create();
    $knowledgeItem = KnowledgeItem::factory()->create();
    $question = Question::factory()->multipleChoice()->create(['knowledge_item_id' => $knowledgeItem->id]);
    $correctOption = $question->options()->create(['text' => 'Correct', 'is_correct' => true]);
    $question->options()->create(['text' => 'Wrong', 'is_correct' => false]);

    $response = $this
        ->actingAs($user)
        ->postJson(route('knowledge-items.test-submissions.store', $knowledgeItem), [
            'answers' => [
                ['question_id' => $question->id, 'option_id' => $correctOption->id],
            ],
        ]);

    $response
        ->assertOk()
        ->assertJson([
            'score' => 1,
            'total' => 1,
            'results' => [
                [
                    'question_id' => $question->id,
                    'correct' => true,
                    'correct_option_id' => $correctOption->id,
                ],
            ],
        ]);
});

test('a wrong multiple choice answer is graded as incorrect', function () {
    $user = User::factory()->create();
    $knowledgeItem = KnowledgeItem::factory()->create();
    $question = Question::factory()->multipleChoice()->create(['knowledge_item_id' => $knowledgeItem->id]);
    $question->options()->create(['text' => 'Correct', 'is_correct' => true]);
    $wrongOption = $question->options()->create(['text' => 'Wrong', 'is_correct' => false]);

    $response = $this
        ->actingAs($user)
        ->postJson(route('knowledge-items.test-submissions.store', $knowledgeItem), [
            'answers' => [
                ['question_id' => $question->id, 'option_id' => $wrongOption->id],
            ],
        ]);

    $response
        ->assertOk()
        ->assertJson([
            'score' => 0,
            'total' => 1,
        ]);
});

test('a free text answer is graded case-insensitively and reveals the correct answer', function () {
    $user = User::factory()->create();
    $knowledgeItem = KnowledgeItem::factory()->create();
    $question = Question::factory()->freeText()->create([
        'knowledge_item_id' => $knowledgeItem->id,
        'correct_answer' => 'Vegetables',
    ]);

    $response = $this
        ->actingAs($user)
        ->postJson(route('knowledge-items.test-submissions.store', $knowledgeItem), [
            'answers' => [
                ['question_id' => $question->id, 'answer' => ' vegetables '],
            ],
        ]);

    $response
        ->assertOk()
        ->assertJson([
            'score' => 1,
            'total' => 1,
            'results' => [
                [
                    'question_id' => $question->id,
                    'correct' => true,
                    'correct_answer' => 'Vegetables',
                ],
            ],
        ]);
});

test('a non-matching free text answer is graded as incorrect', function () {
    $user = User::factory()->create();
    $knowledgeItem = KnowledgeItem::factory()->create();
    $question = Question::factory()->freeText()->create([
        'knowledge_item_id' => $knowledgeItem->id,
        'correct_answer' => 'Vegetables',
    ]);

    $response = $this
        ->actingAs($user)
        ->postJson(route('knowledge-items.test-submissions.store', $knowledgeItem), [
            'answers' => [
                ['question_id' => $question->id, 'answer' => 'Books'],
            ],
        ]);

    $response->assertOk()->assertJson(['score' => 0, 'total' => 1]);
});

test('the answers field is required', function () {
    $user = User::factory()->create();
    $knowledgeItem = KnowledgeItem::factory()->create();

    $response = $this
        ->actingAs($user)
        ->postJson(route('knowledge-items.test-submissions.store', $knowledgeItem), []);

    $response->assertUnprocessable()->assertJsonValidationErrors('answers');
});

test('a question id must belong to the given knowledge item', function () {
    $user = User::factory()->create();
    $knowledgeItem = KnowledgeItem::factory()->create();
    $otherKnowledgeItem = KnowledgeItem::factory()->create();
    $question = Question::factory()->freeText()->create(['knowledge_item_id' => $otherKnowledgeItem->id]);

    $response = $this
        ->actingAs($user)
        ->postJson(route('knowledge-items.test-submissions.store', $knowledgeItem), [
            'answers' => [
                ['question_id' => $question->id, 'answer' => 'anything'],
            ],
        ]);

    $response->assertUnprocessable()->assertJsonValidationErrors('answers.0.question_id');
});
