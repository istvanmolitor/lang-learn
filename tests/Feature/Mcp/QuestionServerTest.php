<?php

use App\Mcp\Servers\QuestionServer;
use App\Mcp\Tools\CreateQuestionTool;
use App\Mcp\Tools\DeleteQuestionTool;
use App\Mcp\Tools\GetQuestionTool;
use App\Mcp\Tools\ListQuestionsTool;
use App\Mcp\Tools\UpdateQuestionTool;
use App\Models\KnowledgeItem;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\ReadingComprehension;

test('the question tools are registered', function () {
    QuestionServer::tools()->assertRegistered([
        ListQuestionsTool::class,
        GetQuestionTool::class,
        CreateQuestionTool::class,
        UpdateQuestionTool::class,
        DeleteQuestionTool::class,
    ]);
});

test('questions can be listed for a lesson', function () {
    $lesson = Lesson::factory()->create(['knowledge_item_id' => KnowledgeItem::factory()->create()->id]);
    Question::factory()->create(['knowledge_item_id' => $lesson->knowledge_item_id]);
    Question::factory()->create();

    QuestionServer::tool(ListQuestionsTool::class, ['lesson' => $lesson->slug])
        ->assertOk()
        ->assertStructuredContentCount(1, 'questions');
});

test('questions can be listed for a reading comprehension', function () {
    $readingComprehension = ReadingComprehension::factory()->create();
    Question::factory()->create(['knowledge_item_id' => $readingComprehension->knowledge_item_id]);

    QuestionServer::tool(ListQuestionsTool::class, ['reading_comprehension_id' => $readingComprehension->id])
        ->assertOk()
        ->assertStructuredContentCount(1, 'questions');
});

test('listing questions requires exactly one owner', function () {
    QuestionServer::tool(ListQuestionsTool::class, [])->assertHasErrors();

    $lesson = Lesson::factory()->create();
    $readingComprehension = ReadingComprehension::factory()->create();

    QuestionServer::tool(ListQuestionsTool::class, [
        'lesson' => $lesson->slug,
        'reading_comprehension_id' => $readingComprehension->id,
    ])->assertHasErrors();
});

test('a question can be fetched with its options', function () {
    $question = Question::factory()->multipleChoice()->create();
    $question->options()->create(['text' => 'Correct', 'is_correct' => true]);
    $question->options()->create(['text' => 'Wrong', 'is_correct' => false]);

    QuestionServer::tool(GetQuestionTool::class, ['id' => $question->id])
        ->assertOk()
        ->assertStructuredContentPaths([
            'id' => $question->id,
            'options.0.text' => 'Correct',
        ]);
});

test('fetching an unknown question returns an error', function () {
    QuestionServer::tool(GetQuestionTool::class, ['id' => 999])
        ->assertHasErrors(['999'])
        ->assertSee('not found');
});

test('a multiple choice question can be created for a lesson', function () {
    $lesson = Lesson::factory()->create(['knowledge_item_id' => KnowledgeItem::factory()->create()->id]);

    QuestionServer::tool(CreateQuestionTool::class, [
        'lesson' => $lesson->slug,
        'type' => Question::TYPE_MULTIPLE_CHOICE,
        'question' => 'Which is correct?',
        'options' => [
            ['text' => 'Right', 'is_correct' => true],
            ['text' => 'Wrong', 'is_correct' => false],
        ],
    ])->assertOk();

    $question = Question::query()->where('knowledge_item_id', $lesson->knowledge_item_id)->firstOrFail();
    expect($question->options()->count())->toBe(2);
    expect($question->options()->where('is_correct', true)->count())->toBe(1);
});

test('a free text question can be created for a reading comprehension', function () {
    $readingComprehension = ReadingComprehension::factory()->create();

    QuestionServer::tool(CreateQuestionTool::class, [
        'reading_comprehension_id' => $readingComprehension->id,
        'type' => Question::TYPE_FREE_TEXT,
        'question' => 'Where did they go?',
        'correct_answer' => 'market',
    ])->assertOk();

    $question = Question::query()->where('knowledge_item_id', $readingComprehension->knowledge_item_id)->firstOrFail();
    expect($question->correct_answer)->toBe('market');
});

test('creating a question without an owner fails validation', function () {
    QuestionServer::tool(CreateQuestionTool::class, [
        'type' => Question::TYPE_FREE_TEXT,
        'question' => 'Where did they go?',
        'correct_answer' => 'market',
    ])->assertHasErrors();
});

test('creating a multiple choice question without a correct option fails validation', function () {
    $lesson = Lesson::factory()->create();

    QuestionServer::tool(CreateQuestionTool::class, [
        'lesson' => $lesson->slug,
        'type' => Question::TYPE_MULTIPLE_CHOICE,
        'question' => 'Which is correct?',
        'options' => [
            ['text' => 'A', 'is_correct' => false],
            ['text' => 'B', 'is_correct' => false],
        ],
    ])->assertHasErrors();
});

test('creating a free text question without a correct answer fails validation', function () {
    $lesson = Lesson::factory()->create();

    QuestionServer::tool(CreateQuestionTool::class, [
        'lesson' => $lesson->slug,
        'type' => Question::TYPE_FREE_TEXT,
        'question' => 'Where did they go?',
    ])->assertHasErrors();
});

test('a question can be partially updated', function () {
    $question = Question::factory()->freeText()->create();

    QuestionServer::tool(UpdateQuestionTool::class, [
        'id' => $question->id,
        'question' => 'New question text',
    ])->assertOk();

    expect($question->fresh()->question)->toBe('New question text');
});

test('updating a question can replace its options', function () {
    $question = Question::factory()->multipleChoice()->create();
    $question->options()->create(['text' => 'Old', 'is_correct' => true]);

    QuestionServer::tool(UpdateQuestionTool::class, [
        'id' => $question->id,
        'options' => [
            ['text' => 'New right', 'is_correct' => true],
            ['text' => 'New wrong', 'is_correct' => false],
        ],
    ])->assertOk();

    $question->refresh();
    expect($question->options()->count())->toBe(2);
    expect($question->options()->pluck('text')->all())->toBe(['New right', 'New wrong']);
});

test('updating a multiple choice question with options missing a correct one fails validation', function () {
    $question = Question::factory()->multipleChoice()->create();
    $question->options()->create(['text' => 'Old', 'is_correct' => true]);

    QuestionServer::tool(UpdateQuestionTool::class, [
        'id' => $question->id,
        'options' => [
            ['text' => 'A', 'is_correct' => false],
            ['text' => 'B', 'is_correct' => false],
        ],
    ])->assertHasErrors();
});

test('updating an unknown question returns an error', function () {
    QuestionServer::tool(UpdateQuestionTool::class, [
        'id' => 999,
        'question' => 'New text',
    ])->assertHasErrors(['999'])->assertSee('not found');
});

test('a question can be deleted', function () {
    $question = Question::factory()->create();

    QuestionServer::tool(DeleteQuestionTool::class, ['id' => $question->id])->assertOk();

    expect($question->fresh())->toBeNull();
});

test('deleting an unknown question returns an error', function () {
    QuestionServer::tool(DeleteQuestionTool::class, ['id' => 999])
        ->assertHasErrors(['999'])
        ->assertSee('not found');
});
