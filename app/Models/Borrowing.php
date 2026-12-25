<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

#[Fillable([
    'borrowing_code',
    'member_id',
    'book_copy_id',
    'processed_by',
    'reservation_id',
    'borrowed_at',
    'due_date',
    'returned_at',
    'extended_count',
    'return_condition',
    'status',
    'notes',
])]
class Borrowing extends Model
{
    public const STATUSES = [
        'borrowed' => 'Dipinjam',
        'returned' => 'Dikembalikan',
        'overdue' => 'Terlambat',
        'lost' => 'Hilang',
    ];

    public const RETURN_CONDITIONS = [
        'good' => 'Baik',
        'fair' => 'Cukup',
        'damaged' => 'Rusak',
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
            'borrowed_at' => 'datetime',
            'due_date' => 'date',
            'returned_at' => 'datetime',
            'extended_count' => 'integer',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function bookCopy(): BelongsTo
    {
        return $this->belongsTo(BookCopy::class);
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(BookReservation::class, 'reservation_id');
    }

    public function fines(): HasMany
    {
        return $this->hasMany(Fine::class);
    }

    public static function generateBorrowingCode(?Carbon $date = null): string
    {
        $date ??= now('Asia/Makassar');
        $prefix = 'BRW-' . $date->format('Ymd') . '-';

        $lastCode = static::query()
            ->where('borrowing_code', 'like', "{$prefix}%")
            ->orderByDesc('borrowing_code')
            ->value('borrowing_code');

        $nextNumber = 1;
        if (is_string($lastCode) && preg_match('/(\d+)$/', $lastCode, $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }

    public function isActive(): bool
    {
        return in_array($this->status, ['borrowed', 'overdue'], true);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'borrowed' => 'bg-primary-subtle text-primary border border-primary-subtle',
            'returned' => 'bg-success-subtle text-success border border-success-subtle',
            'overdue' => 'bg-danger-subtle text-danger border border-danger-subtle',
            'lost' => 'bg-dark-subtle text-dark border border-dark-subtle',
            default => 'bg-secondary-subtle text-secondary border border-secondary-subtle',
        };
    }

    public function getReturnConditionLabelAttribute(): ?string
    {
        if (! $this->return_condition) {
            return null;
        }

        return self::RETURN_CONDITIONS[$this->return_condition] ?? ucfirst((string) $this->return_condition);
    }
}
