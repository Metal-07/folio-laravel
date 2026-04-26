<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Book extends Model
{
    protected $fillable = [
        'title', 'author', 'genre', 'description',
        'cover_image', 'published_year', 'isbn', 'user_id',
    ];

    public const GENRES = [
        'fiction'     => 'Fiction',
        'non-fiction' => 'Non-Fiction',
        'mystery'     => 'Mystery & Thriller',
        'sci-fi'      => 'Science Fiction',
        'fantasy'     => 'Fantasy',
        'romance'     => 'Romance',
        'biography'   => 'Biography',
        'history'     => 'History',
        'self-help'   => 'Self-Help',
        'poetry'      => 'Poetry',
        'other'       => 'Other',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->latest();
    }

    public function readingListEntries(): HasMany
    {
        return $this->hasMany(ReadingList::class);
    }

    public function getAverageRatingAttribute(): ?float
    {
        $avg = $this->reviews()->avg('rating');
        return $avg ? round($avg, 1) : null;
    }

    public function getReviewCountAttribute(): int
    {
        return $this->reviews()->count();
    }

    public function getGenreLabelAttribute(): string
    {
        return self::GENRES[$this->genre] ?? ucfirst($this->genre);
    }

    public function getStarDisplayAttribute(): array
    {
        $avg = $this->average_rating;
        if ($avg === null) return [];
        $full  = (int) $avg;
        $half  = ($avg - $full >= 0.5) ? 1 : 0;
        $empty = 5 - $full - $half;
        return array_merge(
            array_fill(0, $full,  'full'),
            array_fill(0, $half,  'half'),
            array_fill(0, $empty, 'empty')
        );
    }

    public function getRatingBreakdownAttribute(): array
    {
        $total = $this->review_count;
        $breakdown = [];
        for ($i = 5; $i >= 1; $i--) {
            $count = $this->reviews()->where('rating', $i)->count();
            $breakdown[$i] = [
                'count' => $count,
                'pct'   => $total > 0 ? round($count / $total * 100) : 0,
            ];
        }
        return $breakdown;
    }
}
