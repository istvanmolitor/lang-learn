<?php

use App\Models\Question;

test('matchesAnswer compares loosely, trimming whitespace and ignoring case', function () {
    $question = new Question(['correct_answer' => 'Vegetables']);

    expect($question->matchesAnswer('vegetables'))->toBeTrue()
        ->and($question->matchesAnswer('  VEGETABLES  '))->toBeTrue()
        ->and($question->matchesAnswer('books'))->toBeFalse();
});

test('matchesAnswer returns false when no correct answer is stored', function () {
    $question = new Question(['correct_answer' => null]);

    expect($question->matchesAnswer('anything'))->toBeFalse();
});
