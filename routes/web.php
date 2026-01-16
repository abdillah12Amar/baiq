<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GameController;
use App\Models\GameHistory;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $histories = GameHistory::where('user_id', Auth::id())
                            ->latest()
                            ->take(5)
                            ->get();
    return view('dashboard', compact('histories'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/games', function () {
    return view('games');
})->middleware(['auth', 'verified'])->name('games.index');

Route::get('/parents', function () {
    return view('parents');
})->middleware(['auth', 'verified'])->name('parents');

Route::get('/faq', function () {
    return view('faq');
})->middleware(['auth', 'verified'])->name('faq');

Route::get('/games/quiz', function () {
    return view('games.quiz_select');
})->middleware(['auth', 'verified'])->name('games.quiz.select');

Route::get('/games/quiz/remaja', function () {
    return view('games.quiz_remaja');
})->middleware(['auth', 'verified'])->name('games.quiz.remaja');

Route::get('/games/quiz/ayah', function () {
    return view('games.quiz_ayah');
})->middleware(['auth', 'verified'])->name('games.quiz.ayah');

Route::get('/games/puzzle', function () {
    return view('games.puzzle');
})->middleware(['auth', 'verified'])->name('games.puzzle');

Route::get('/games/match', function () {
    return view('games.match');
})->middleware(['auth', 'verified'])->name('games.match');

Route::middleware('auth')->group(function () {
    Route::post('/games/complete', [GameController::class, 'complete'])->name('games.complete');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
