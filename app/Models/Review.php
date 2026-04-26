<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Review extends Model
{
    protected $fillable = ['book_id', 'user_id', 'rating', 'title', 'body'];

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function likes(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'review_likes');
    }

    public function getLikeCountAttribute(): int
    {
        return $this->likes()->count();
    }

    public function getStarsAttribute(): array
    {
        return array_merge(
            array_fill(0, $this->rating, 'full'),
            array_fill(0, 5 - $this->rating, 'empty')
        );
    }
}
