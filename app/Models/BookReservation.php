<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

#[Fillable([
    'reservation_code',
    'member_id',
    'book_id',
    'book_copy_id',
    'reserved_at',
    'expires_at',
    'status',
    'notes',
])]
class BookReservation extends Model
{
    public const STATUSES = [
        'pending' => 'Menunggu',
        'ready' => 'Siap Diambil',
        'fulfilled' => 'Terpenuhi',
        'cancelled' => 'Dibatalkan',
        'expired' => 'Kedaluwarsa',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'reserved_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function bookCopy(): BelongsTo
    {
        return $this->belongsTo(BookCopy::class);
    }

    public function borrowing(): HasOne
    {
        return $this->hasOne(Borrowing::class, 'reservation_id');
    }

    public static function generateReservationCode(?Carbon $date = null): string
    {
        $date ??= now('Asia/Makassar');
        $prefix = 'RSV-' . $date->format('Ymd') . '-';

        $lastCode = static::query()
            ->where('reservation_code', 'like', "{$prefix}%")
            ->orderByDesc('reservation_code')
            ->value('reservation_code');

        $nextNumber = 1;
        if (is_string($lastCode) && preg_match('/(\d+)$/', $lastCode, $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'bg-warning-subtle text-warning border border-warning-subtle',
            'ready' => 'bg-info-subtle text-info border border-info-subtle',
            'fulfilled' => 'bg-success-subtle text-success border border-success-subtle',
            'cancelled' => 'bg-secondary-subtle text-secondary border border-secondary-subtle',
            'expired' => 'bg-danger-subtle text-danger border border-danger-subtle',
            default => 'bg-secondary-subtle text-secondary border border-secondary-subtle',
        };
    }
}
