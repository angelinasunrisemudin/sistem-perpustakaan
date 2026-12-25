<?php

namespace App\Services;

use App\Models\Borrowing;
use App\Models\Fine;
use Carbon\CarbonInterface;
use DomainException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class FineService
{
    public const TIMEZONE = 'Asia/Makassar';

    public const DEFAULT_DAILY_RATE = 1000;

    public const DEFAULT_DAMAGED_FINE = 25000;

    public const DEFAULT_LOST_FINE = 100000;

    public function calculateLateDays(CarbonInterface|string $dueDate, CarbonInterface|string|null $returnedAt = null): int
    {
        $due = Carbon::parse($dueDate, self::TIMEZONE)->timezone(self::TIMEZONE)->startOfDay();
        $returned = $returnedAt
            ? Carbon::parse($returnedAt, self::TIMEZONE)->timezone(self::TIMEZONE)->startOfDay()
            : today(self::TIMEZONE);

        return max(0, (int) $due->diffInDays($returned, false));
    }

    public function createLateFine(Borrowing $borrowing, CarbonInterface|string|null $returnedAt = null): ?Fine
    {
        $lateDays = $this->calculateLateDays($borrowing->due_date, $returnedAt);

        if ($lateDays <= 0) {
            return null;
        }

        $dailyRate = self::DEFAULT_DAILY_RATE;

        return Fine::create([
            'borrowing_id' => $borrowing->id,
            'member_id' => $borrowing->member_id,
            'fine_type' => 'late',
            'late_days' => $lateDays,
            'daily_rate' => $dailyRate,
            'amount' => $lateDays * $dailyRate,
            'status' => 'unpaid',
            'notes' => "Denda keterlambatan pengembalian {$lateDays} hari.",
        ]);
    }

    public function createConditionFine(
        Borrowing $borrowing,
        string $condition,
        ?int $amount = null,
        ?string $notes = null,
    ): ?Fine {
        if (! in_array($condition, ['damaged', 'lost'], true)) {
            return null;
        }

        $defaultAmount = $condition === 'lost' ? self::DEFAULT_LOST_FINE : self::DEFAULT_DAMAGED_FINE;
        $finalAmount = $amount ?? $defaultAmount;

        if ($finalAmount <= 0) {
            return null;
        }

        $defaultNote = $condition === 'lost'
            ? 'Denda penggantian buku hilang.'
            : 'Denda perbaikan buku rusak.';

        return Fine::create([
            'borrowing_id' => $borrowing->id,
            'member_id' => $borrowing->member_id,
            'fine_type' => $condition,
            'late_days' => 0,
            'daily_rate' => 0,
            'amount' => $finalAmount,
            'status' => 'unpaid',
            'notes' => $notes ?: $defaultNote,
        ]);
    }

    public function markAsPaid(Fine $fine, int $paidByUserId, ?string $notes = null): Fine
    {
        return DB::transaction(function () use ($fine, $paidByUserId, $notes) {
            $lockedFine = Fine::query()->lockForUpdate()->findOrFail($fine->id);

            if ($lockedFine->status !== 'unpaid') {
                throw new DomainException('Denda ini sudah diproses dan tidak berstatus belum lunas.');
            }

            $lockedFine->update([
                'status' => 'paid',
                'paid_by' => $paidByUserId,
                'paid_at' => now(self::TIMEZONE),
                'notes' => $notes ?: $lockedFine->notes,
            ]);

            return $lockedFine->fresh();
        });
    }

    public function waive(Fine $fine, int $userId, string $reason): Fine
    {
        return DB::transaction(function () use ($fine, $userId, $reason) {
            $lockedFine = Fine::query()->lockForUpdate()->findOrFail($fine->id);

            if ($lockedFine->status !== 'unpaid') {
                throw new DomainException('Denda ini sudah diproses dan tidak dapat dibebaskan.');
            }

            $lockedFine->update([
                'status' => 'waived',
                'paid_by' => $userId,
                'paid_at' => now(self::TIMEZONE),
                'notes' => $reason,
            ]);

            return $lockedFine->fresh();
        });
    }
}
