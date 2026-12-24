<?php

use App\Http\Controllers\CardController;
use App\Http\Controllers\DeckController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\LessonController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');

    Route::resource('languages', LanguageController::class)->except('show');
    Route::resource('decks', DeckController::class)->except('show');
    Route::resource('cards', CardController::class)->except('show');
    Route::resource('lessons', LessonController::class);
});

require __DIR__.'/settings.php';
