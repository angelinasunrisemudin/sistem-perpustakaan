<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'member_code',
    'identity_number',
    'phone',
    'address',
    'join_date',
    'expired_date',
    'status',
    'max_borrow_quota',
])]
class Member extends Model
{
    public const STATUSES = [
        'active' => 'Aktif',
        'suspended' => 'Ditangguhkan',
        'inactive' => 'Nonaktif',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'join_date' => 'date',
            'expired_date' => 'date',
            'max_borrow_quota' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }

    public function activeBorrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class)->whereIn('status', ['borrowed', 'overdue']);
    }

    public function fines(): HasMany
    {
        return $this->hasMany(Fine::class);
    }

    public function unpaidFines(): HasMany
    {
        return $this->hasMany(Fine::class)->where('status', 'unpaid');
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(BookReservation::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(BookReview::class);
    }

    public function isActive(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        if ($this->expired_date !== null && $this->expired_date->lt(today())) {
            return false;
        }

        return true;
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('status', 'active')
            ->where(function (Builder $subQuery): void {
                $subQuery->whereNull('expired_date')
                    ->orWhereDate('expired_date', '>=', today());
            });
    }

    public static function generateMemberCode(?int $year = null): string
    {
        $year ??= (int) now()->format('Y');
        $prefix = "ANG-{$year}-";

        $lastCode = static::query()
            ->where('member_code', 'like', "{$prefix}%")
            ->orderByDesc('member_code')
            ->value('member_code');

        $nextNumber = 1;
        if (is_string($lastCode) && preg_match('/(\d+)$/', $lastCode, $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        return $prefix.str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'active' => 'bg-success-subtle text-success border border-success-subtle',
            'suspended' => 'bg-warning-subtle text-warning border border-warning-subtle',
            'inactive' => 'bg-danger-subtle text-danger border border-danger-subtle',
            default => 'bg-secondary-subtle text-secondary border border-secondary-subtle',
        };
    }
}
