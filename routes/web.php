<?php

use App\Http\Controllers\CardController;
use App\Http\Controllers\CardReviewController;
use App\Http\Controllers\DeckController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\LessonReviewController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\QuestionTestController;
use App\Http\Controllers\ReadingComprehensionController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');

    Route::resource('languages', LanguageController::class)->except('show');
    Route::resource('decks', DeckController::class);
    Route::resource('cards', CardController::class)->except('show');
    Route::resource('lessons', LessonController::class);
    Route::resource('reading-comprehensions', ReadingComprehensionController::class);

    Route::get('lessons/{lesson}/test', [LessonController::class, 'test'])
        ->name('lessons.test');
    Route::get('reading-comprehensions/{readingComprehension}/test', [ReadingComprehensionController::class, 'test'])
        ->name('reading-comprehensions.test');

    Route::post('cards/{card}/reviews', [CardReviewController::class, 'store'])
        ->name('cards.reviews.store');
    Route::post('lessons/{lesson}/reviews', [LessonReviewController::class, 'store'])
        ->name('lessons.reviews.store');

    Route::post('knowledge-items/{knowledgeItem}/questions', [QuestionController::class, 'store'])
        ->name('knowledge-items.questions.store');
    Route::put('questions/{question}', [QuestionController::class, 'update'])
        ->name('questions.update');
    Route::delete('questions/{question}', [QuestionController::class, 'destroy'])
        ->name('questions.destroy');

    Route::post('knowledge-items/{knowledgeItem}/test-submissions', [QuestionTestController::class, 'store'])
        ->name('knowledge-items.test-submissions.store');
});

require __DIR__.'/settings.php';
