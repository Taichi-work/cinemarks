<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // リレーション: レビュー
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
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

    // 管理者かどうかを判定
    public function isAdmin(): bool
    {
        // 方法1: email で判定する場合
        return $this->email === 'admin@admin.com';
        
        // 方法2: users テーブルに is_admin カラムを追加する場合
        // return $this->is_admin === true;
    }
}
