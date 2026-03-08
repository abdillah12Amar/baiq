<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GameController;
use App\Models\GameHistory;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $userId = Auth::id();
    $histories = GameHistory::where('user_id', $userId)
        ->latest()
        ->take(5)
        ->get();

    $xp = optional(Auth::user())->xp ?? 0;

    $topicCompleted = GameHistory::where('user_id', $userId)
        ->distinct('game_type')
        ->count('game_type');

    $days = GameHistory::where('user_id', $userId)
        ->orderByDesc('created_at')
        ->get(['created_at'])
        ->map(fn($h) => Carbon::parse($h->created_at)->startOfDay()->toDateString())
        ->unique()
        ->values();

    $streak = 0;
    if ($days->isNotEmpty()) {
        $streak = 1;
        for ($i = 1; $i < $days->count(); $i++) {
            $prev = Carbon::parse($days[$i - 1]);
            $curr = Carbon::parse($days[$i]);
            if ($prev->diffInDays($curr) === 1) {
                $streak++;
            } else {
                break;
            }
        }
    }

    $badgeThresholds = [100, 500, 1000, 2500, 5000, 10000];
    $badges = collect($badgeThresholds)->filter(fn ($t) => $xp >= $t)->count();

    return view('dashboard', compact('histories', 'streak', 'badges', 'topicCompleted', 'xp'));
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

Route::get('/games/ular-tangga', function () {
    return view('games.snl');
})->middleware(['auth', 'verified'])->name('games.snl');

Route::middleware('auth')->group(function () {
    Route::post('/games/complete', [GameController::class, 'complete'])->name('games.complete');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
