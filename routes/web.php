<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;
use Illuminate\Support\Facades\Route;

// トップページ
Route::get('/', function () {
    return redirect()->route('movies.index');
});

Route::get('/dashboard', function () {
    return redirect()->route('movies.index');
})->middleware(['auth'])->name('dashboard');

// 映画関連のルート
Route::resource('movies', MovieController::class);

// レビュー関連のルート
Route::get('movies/{movie}/reviews/create', [ReviewController::class, 'create'])
    ->name('movies.reviews.create');
Route::post('movies/{movie}/reviews', [ReviewController::class, 'store'])
    ->name('movies.reviews.store');
Route::resource('reviews', ReviewController::class)->except(['index', 'create', 'store']);

// コメント関連のルート
Route::post('reviews/{review}/comments', [CommentController::class, 'store'])
    ->name('reviews.comments.store')
    ->middleware('auth');
Route::delete('comments/{comment}', [CommentController::class, 'destroy'])
    ->name('comments.destroy')
    ->middleware('auth');

// いいね関連のルート
Route::post('reviews/{review}/like', [LikeController::class, 'store'])
    ->name('reviews.like')
    ->middleware('auth');
Route::delete('reviews/{review}/unlike', [LikeController::class, 'destroy'])
    ->name('reviews.unlike')
    ->middleware('auth');

// Breeze の認証ルート
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';