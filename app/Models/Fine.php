<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'borrowing_id',
    'member_id',
    'paid_by',
    'fine_type',
    'late_days',
    'daily_rate',
    'amount',
    'status',
    'paid_at',
    'notes',
])]
class Fine extends Model
{
    public const TYPES = [
        'late' => 'Keterlambatan',
        'damaged' => 'Kerusakan Buku',
        'lost' => 'Buku Hilang',
    ];

    public const STATUSES = [
        'unpaid' => 'Belum Lunas',
        'paid' => 'Lunas',
        'waived' => 'Dibebaskan',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'late_days' => 'integer',
            'daily_rate' => 'integer',
            'amount' => 'integer',
            'paid_at' => 'datetime',
        ];
    }

    public function borrowing(): BelongsTo
    {
        return $this->belongsTo(Borrowing::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function paidBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paid_by');
    }

    public function getFineTypeLabelAttribute(): string
    {
        return self::TYPES[$this->fine_type] ?? ucfirst((string) $this->fine_type);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'unpaid' => 'bg-danger-subtle text-danger border border-danger-subtle',
            'paid' => 'bg-success-subtle text-success border border-success-subtle',
            'waived' => 'bg-secondary-subtle text-secondary border border-secondary-subtle',
            default => 'bg-secondary-subtle text-secondary border border-secondary-subtle',
        };
    }

    public function getFormattedAmountAttribute(): string
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }
}
