<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserProfile extends Model
{
    protected $fillable = [
        'user_id', 'bio', 'avatar', 'favorite_genre', 'website', 'reading_goal',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getBooksReadAttribute(): int
    {
        return $this->user->reviews()->count();
    }

    public function getAverageRatingGivenAttribute(): ?float
    {
        $avg = $this->user->reviews()->avg('rating');
        return $avg ? round($avg, 1) : null;
    }

    public function getGenreLabelAttribute(): string
    {
        return Book::GENRES[$this->favorite_genre] ?? '';
    }
}
