<?php

use App\Http\Controllers\EventController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// トップページは、イベント一覧に移動する
Route::get('/', fn () => redirect()->route('events.index'));

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ログインが必要なルート
// ※ /events/create を先に登録しないと、/events/{event}（詳細）に「create」というIDとして吸い込まれて404になる
Route::middleware('auth')->group(function () {
    Route::resource('events', EventController::class)->only(['create', 'store']);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ログインしなくても見られるルート（一覧・詳細）
Route::resource('events', EventController::class)->only(['index', 'show']);

require __DIR__.'/auth.php';
