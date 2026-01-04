<?php

// app/Http/Controllers/CommentController.php
namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Review;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * コメントを保存
     */
    public function store(Request $request, Review $review)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $user = $request->user();

        $comment = Comment::create([
            'user_id' => $user->id,
            'review_id' => $review->id,
            'content' => $validated['content'],
        ]);

        return redirect()->route('reviews.show', $review)
            ->with('success', 'コメントを投稿しました');
    }

    /**
     * コメントを削除
     */
    public function destroy(Request $request, Comment $comment)
    {
        // 権限チェック: 管理者またはコメント投稿者本人のみ
        $user = $request->user();
        if (!$user || (!$user->isAdmin() && $comment->user_id !== $user->id)) {
            abort(403, 'このコメントを削除する権限がありません');
        }

        $reviewId = $comment->review_id;
        $comment->delete();

        return redirect()->route('reviews.show', $reviewId)
            ->with('success', 'コメントを削除しました');
    }
}