<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Movie extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'synopsis',
        'release_date',
        'runtime',
        'director',
        'screenplay',
        'poster_image',
        'trailer_url',
        'soundtrack_url',
        'country_id',
    ];

    protected function casts(): array
    {
        return [
            'release_date' => 'date',
        ];
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class, 'movie_genre');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'movie_tag');
    }

    public function castMembers(): BelongsToMany
    {
        return $this->belongsToMany(Cast::class, 'movie_cast')
                    ->withPivot('order')
                    ->orderBy('order');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function averageRating(): float
    {
        return round($this->reviews()->avg('rating') ?? 0, 1);
    }

    public function reviewCount(): int
    {
        return $this->reviews()->count();
    }

    public function ratingDistribution(): array
    {
        return [
            '4.1-5.0' => $this->reviews()->whereBetween('rating', [4.1, 5.0])->count(),
            '3.1-4.0' => $this->reviews()->whereBetween('rating', [3.1, 4.0])->count(),
            '2.1-3.0' => $this->reviews()->whereBetween('rating', [2.1, 3.0])->count(),
            '1.0-2.0' => $this->reviews()->whereBetween('rating', [1.0, 2.0])->count(),
        ];
    }
}