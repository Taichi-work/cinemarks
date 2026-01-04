<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ReviewController extends Controller
{
    use AuthorizesRequests;

    /**
     * レビュー作成フォーム表示（create）
     */
    public function create(Request $request, Movie $movie)
    {
        // ログインチェック
        $user = $request->user();
        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'レビューを投稿するにはログインが必要です');
        }

        // すでにこの映画にレビューを投稿しているかチェック
        $existingReview = Review::where('user_id', $user->id)
            ->where('movie_id', $movie->id)
            ->first();

        if ($existingReview) {
            return redirect()->route('movies.show', $movie)
                ->with('error', 'この映画には既にレビューを投稿済みです');
        }

        return view('reviews.create', compact('movie'));
    }

    /**
     * レビューを保存（store）
     */
    public function store(Request $request, Movie $movie)
    {
        // ログインチェック
        $user = $request->user();
        if (!$user) {
            abort(403, 'ログインが必要です');
        }

        // すでにレビュー済みかチェック
        $existingReview = Review::where('user_id', $user->id)
            ->where('movie_id', $movie->id)
            ->first();

        if ($existingReview) {
            return redirect()->route('movies.show', $movie)
                ->with('error', 'この映画には既にレビューを投稿済みです');
        }

        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'content' => 'required|string',
            'rating' => 'required|numeric|min:1|max:5',
        ]);

        $validated['user_id'] = $user->id;
        $validated['movie_id'] = $movie->id;

        $review = Review::create($validated);

        return redirect()->route('reviews.show', $review)
            ->with('success', 'レビューを投稿しました');
    }

    /**
     * レビュー詳細画面（show）
     */
    public function show(Review $review)
    {
        $review->load(['user', 'movie', 'comments.user', 'likes']);

        return view('reviews.show', compact('review'));
    }

    /**
     * レビュー編集フォーム表示（edit）
     */
    public function edit(Request $request, Review $review)
    {
        // 権限チェック: 管理者または投稿者本人のみ
        $user = $request->user();
        if (!$user || (!$user->isAdmin() && $review->user_id !== $user->id)) {
            abort(403, 'このレビューを編集する権限がありません');
        }

        return view('reviews.edit', compact('review'));
    }

    /**
     * レビューを更新（update）
     */
    public function update(Request $request, Review $review)
    {
        // 権限チェック: 管理者または投稿者本人のみ
        $user = $request->user();
        if (!$user || (!$user->isAdmin() && $review->user_id !== $user->id)) {
            abort(403, 'このレビューを編集する権限がありません');
        }

        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'content' => 'required|string',
            'rating' => 'required|numeric|min:1|max:5',
        ]);

        $review->update($validated);

        return redirect()->route('reviews.show', $review)
            ->with('success', 'レビューを更新しました');
    }

    /**
     * レビューを削除（destroy）
     */
    public function destroy(Request $request, Review $review)
    {
        // 権限チェック: 管理者または投稿者本人のみ
        $user = $request->user();
        if (!$user || (!$user->isAdmin() && $review->user_id !== $user->id)) {
            abort(403, 'このレビューを削除する権限がありません');
        }

        $movieId = $review->movie_id;
        $review->delete();

        return redirect()->route('movies.show', $movieId)
            ->with('success', 'レビューを削除しました');
    }
}