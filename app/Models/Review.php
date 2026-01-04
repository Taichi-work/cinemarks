<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'movie_id',
        'title',
        'content',
        'rating',
    ];

    // comments, likes はリレーションなので $fillable に含めない

    protected $casts = [
        'rating' => 'decimal:1',
    ];

    // リレーション: ユーザー
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // リレーション: 映画
    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class);
    }

    // リレーション: コメント
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    // リレーション: いいね
    public function likes(): HasMany
    {
        return $this->hasMany(Like::class);
    }

    // いいね数を取得
    public function likesCount(): int
    {
        return $this->likes()->count();
    }

    // コメント数を取得
    public function commentsCount(): int
    {
        return $this->comments()->count();
    }

    // 特定のユーザーがいいねしているか確認
    public function isLikedBy(?User $user): bool
    {
        if (!$user) return false;
        return $this->likes()->where('user_id', $user->id)->exists();
    }
}