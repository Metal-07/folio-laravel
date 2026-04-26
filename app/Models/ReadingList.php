<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReadingList extends Model
{
    protected $fillable = ['user_id', 'book_id', 'status'];

    public const STATUSES = [
        'want'    => 'Want to Read',
        'reading' => 'Currently Reading',
        'read'    => 'Already Read',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
