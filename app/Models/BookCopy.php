<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'book_id',
    'inventory_code',
    'condition',
    'status',
    'acquired_date',
    'notes',
])]
class BookCopy extends Model
{
    public const CONDITIONS = [
        'good' => 'Baik',
        'fair' => 'Cukup',
        'damaged' => 'Rusak',
    ];

    public const STATUSES = [
        'available' => 'Tersedia',
        'borrowed' => 'Dipinjam',
        'reserved' => 'Direservasi',
        'maintenance' => 'Perawatan',
        'lost' => 'Hilang',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'acquired_date' => 'date',
        ];
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(BookReservation::class);
    }

    public function getConditionLabelAttribute(): string
    {
        return self::CONDITIONS[$this->condition] ?? ucfirst((string) $this->condition);
    }

    public function getConditionBadgeClassAttribute(): string
    {
        return match ($this->condition) {
            'good' => 'bg-success-subtle text-success border border-success-subtle',
            'fair' => 'bg-warning-subtle text-warning border border-warning-subtle',
            'damaged' => 'bg-danger-subtle text-danger border border-danger-subtle',
            default => 'bg-secondary-subtle text-secondary border border-secondary-subtle',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'available' => 'bg-success-subtle text-success border border-success-subtle',
            'borrowed' => 'bg-primary-subtle text-primary border border-primary-subtle',
            'reserved' => 'bg-info-subtle text-info border border-info-subtle',
            'maintenance' => 'bg-warning-subtle text-warning border border-warning-subtle',
            'lost' => 'bg-danger-subtle text-danger border border-danger-subtle',
            default => 'bg-secondary-subtle text-secondary border border-secondary-subtle',
        };
    }
}
