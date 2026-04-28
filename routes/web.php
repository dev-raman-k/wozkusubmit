<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\OptionController;
use App\Http\Controllers\AttemptController;

Route::get('/', function () {
    return redirect()->route('quizzes.index');
});

// Quiz Routes
Route::prefix('quizzes')->name('quizzes.')->group(function () {
    Route::get('/', [QuizController::class, 'index'])->name('index');
    Route::get('/create', [QuizController::class, 'create'])->name('create');
    Route::post('/', [QuizController::class, 'store'])->name('store');
    Route::get('/{quiz}/edit', [QuizController::class, 'edit'])->name('edit');
    Route::put('/{quiz}', [QuizController::class, 'update'])->name('update');
    Route::get('/{quiz}', [QuizController::class, 'show'])->name('show');
    Route::post('/{quiz}/publish', [QuizController::class, 'publish'])->name('publish');
    Route::get('/{quiz}/results', [QuizController::class, 'results'])->name('results');
    Route::delete('/{quiz}', [QuizController::class, 'destroy'])->name('destroy');
});

// Question Routes
Route::prefix('quizzes/{quiz}/questions')->name('questions.')->group(function () {
    Route::get('/create', [QuestionController::class, 'create'])->name('create');
    Route::post('/', [QuestionController::class, 'store'])->name('store');
    Route::get('/{question}/edit', [QuestionController::class, 'edit'])->name('edit');
    Route::put('/{question}', [QuestionController::class, 'update'])->name('update');
    Route::delete('/{question}', [QuestionController::class, 'destroy'])->name('destroy');
    Route::post('/reorder', [QuestionController::class, 'reorder'])->name('reorder');
});

// Option Routes
Route::prefix('questions/{question}/options')->name('options.')->group(function () {
    Route::post('/', [OptionController::class, 'store'])->name('store');
    Route::put('/{option}', [OptionController::class, 'update'])->name('update');
    Route::delete('/{option}', [OptionController::class, 'destroy'])->name('destroy');
});

// Attempt Routes
Route::prefix('quizzes/{quiz}/attempt')->name('attempts.')->group(function () {
    Route::post('/start', [AttemptController::class, 'start'])->name('start');
});

Route::prefix('attempts')->name('attempts.')->group(function () {
    Route::get('/{attempt}', [AttemptController::class, 'show'])->name('show');
    Route::post('/{attempt}/answer', [AttemptController::class, 'saveAnswer'])->name('saveAnswer');
    Route::post('/{attempt}/submit', [AttemptController::class, 'submit'])->name('submit');
    Route::get('/{attempt}/result', [AttemptController::class, 'result'])->name('result');
});

Route::get('quizzes/{quiz}/attempts', [AttemptController::class, 'list'])->name('attempts.list');
