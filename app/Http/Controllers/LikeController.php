<?php

// app/Http/Controllers/LikeController.php
namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Review;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    /**
     * いいねを追加
     */
    public function store(Request $request, Review $review)
    {
        $user = $request->user();

        // すでにいいねしているかチェック
        $existingLike = Like::where('user_id', $user->id)
            ->where('review_id', $review->id)
            ->first();

        if ($existingLike) {
            return back()->with('error', '既にいいね済みです');
        }

        Like::create([
            'user_id' => $user->id,
            'review_id' => $review->id,
        ]);

        return back()->with('success', 'いいねしました');
    }

    /**
     * いいねを削除
     */
    public function destroy(Request $request, Review $review)
    {
        $user = $request->user();

        $like = Like::where('user_id', $user->id)
            ->where('review_id', $review->id)
            ->first();

        if (!$like) {
            return back()->with('error', 'いいねが見つかりません');
        }

        $like->delete();

        return back()->with('success', 'いいねを取り消しました');
    }
}