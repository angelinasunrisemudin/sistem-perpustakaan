<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

#[Fillable([
    'category_id',
    'author_id',
    'publisher_id',
    'title',
    'slug',
    'isbn',
    'publication_year',
    'pages',
    'language',
    'shelf_location',
    'synopsis',
    'cover_image',
])]
class Book extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'publication_year' => 'integer',
            'pages' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(Publisher::class);
    }

    public function copies(): HasMany
    {
        return $this->hasMany(BookCopy::class);
    }

    public function availableCopies(): HasMany
    {
        return $this->hasMany(BookCopy::class)->where('status', 'available');
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(BookReservation::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(BookReview::class);
    }

    public function visibleReviews(): HasMany
    {
        return $this->hasMany(BookReview::class)->where('is_visible', true);
    }

    public function borrowings(): HasManyThrough
    {
        return $this->hasManyThrough(Borrowing::class, BookCopy::class);
    }

    /**
     * Scope a query to include total and available copy counts.
     */
    public function scopeWithCopyCounts(Builder $query): Builder
    {
        return $query->withCount([
            'copies',
            'copies as available_copies_count' => fn (Builder $subQuery) => $subQuery->where('status', 'available'),
        ]);
    }

    /**
     * Get available stock dynamically from book copies.
     */
    public function getAvailableStockAttribute(): int
    {
        if (array_key_exists('available_copies_count', $this->attributes)) {
            return (int) $this->attributes['available_copies_count'];
        }

        return $this->availableCopies()->count();
    }
}
