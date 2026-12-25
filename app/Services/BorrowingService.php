<?php

namespace App\Services;

use App\Models\BookCopy;
use App\Models\BookReservation;
use App\Models\Borrowing;
use App\Models\Member;
use DomainException;
use Illuminate\Support\Facades\DB;

class BorrowingService
{
    public const TIMEZONE = 'Asia/Makassar';

    public const LOAN_DAYS = 7;

    public function __construct(
        private readonly FineService $fineService,
    ) {}

    public function borrow(
        Member $member,
        BookCopy $bookCopy,
        int $processedByUserId,
        ?BookReservation $reservation = null,
        ?string $notes = null,
    ): Borrowing {
        return DB::transaction(function () use ($member, $bookCopy, $processedByUserId, $reservation, $notes) {
            $lockedMember = Member::query()->lockForUpdate()->findOrFail($member->id);
            $lockedCopy = BookCopy::query()->lockForUpdate()->findOrFail($bookCopy->id);

            $today = today(self::TIMEZONE);
            if ($lockedMember->status !== 'active' || ($lockedMember->expired_date !== null && $lockedMember->expired_date->lt($today))) {
                throw new DomainException('Anggota tidak aktif atau masa berlaku keanggotaan telah berakhir.');
            }

            $hasUnpaidFines = $lockedMember->fines()->where('status', 'unpaid')->exists();
            if ($hasUnpaidFines) {
                throw new DomainException('Anggota masih memiliki denda yang belum lunas.');
            }

            $activeCount = $lockedMember->borrowings()
                ->whereIn('status', ['borrowed', 'overdue'])
                ->count();

            if ($activeCount >= $lockedMember->max_borrow_quota) {
                throw new DomainException("Kuota peminjaman anggota sudah penuh ({$lockedMember->max_borrow_quota} buku).");
            }

            $isReservedForThisMember = $lockedCopy->status === 'reserved'
                && $reservation !== null
                && $reservation->member_id === $lockedMember->id
                && $reservation->book_copy_id === $lockedCopy->id
                && $reservation->status === 'ready';

            if ($lockedCopy->status !== 'available' && ! $isReservedForThisMember) {
                throw new DomainException('Eksemplar buku tidak tersedia untuk dipinjam.');
            }

            $now = now(self::TIMEZONE);

            $borrowing = Borrowing::create([
                'borrowing_code' => Borrowing::generateBorrowingCode($now),
                'member_id' => $lockedMember->id,
                'book_copy_id' => $lockedCopy->id,
                'processed_by' => $processedByUserId,
                'reservation_id' => $reservation?->id,
                'borrowed_at' => $now,
                'due_date' => $today->copy()->addDays(self::LOAN_DAYS),
                'extended_count' => 0,
                'status' => 'borrowed',
                'notes' => $notes,
            ]);

            $lockedCopy->update(['status' => 'borrowed']);

            return $borrowing;
        });
    }

    public function returnBook(
        Borrowing $borrowing,
        string $returnCondition = 'good',
        ?string $notes = null,
        ?int $conditionFineAmount = null,
    ): Borrowing {
        return DB::transaction(function () use ($borrowing, $returnCondition, $notes, $conditionFineAmount) {
            $lockedBorrowing = Borrowing::query()
                ->with('bookCopy')
                ->lockForUpdate()
                ->findOrFail($borrowing->id);

            if (! in_array($lockedBorrowing->status, ['borrowed', 'overdue'], true)) {
                throw new DomainException('Transaksi peminjaman ini sudah diselesaikan.');
            }

            $returnedAt = now(self::TIMEZONE);
            $newBorrowingStatus = $returnCondition === 'lost' ? 'lost' : 'returned';

            $lockedBorrowing->update([
                'returned_at' => $returnedAt,
                'return_condition' => $returnCondition,
                'status' => $newBorrowingStatus,
                'notes' => $notes !== null && $notes !== '' ? $notes : $lockedBorrowing->notes,
            ]);

            $copy = BookCopy::query()->lockForUpdate()->findOrFail($lockedBorrowing->book_copy_id);
            $copyUpdates = match ($returnCondition) {
                'good' => ['status' => 'available', 'condition' => 'good'],
                'fair' => ['status' => 'available', 'condition' => 'fair'],
                'damaged' => ['status' => 'maintenance', 'condition' => 'damaged'],
                'lost' => ['status' => 'lost'],
                default => throw new DomainException('Kondisi pengembalian tidak valid.'),
            };
            $copy->update($copyUpdates);

            $this->fineService->createLateFine($lockedBorrowing, $returnedAt);

            if (in_array($returnCondition, ['damaged', 'lost'], true)) {
                $this->fineService->createConditionFine($lockedBorrowing, $returnCondition, $conditionFineAmount, $notes);
            }

            return $lockedBorrowing->fresh(['member', 'bookCopy.book', 'fines']);
        });
    }

    public function extend(Borrowing $borrowing): Borrowing
    {
        return DB::transaction(function () use ($borrowing) {
            $lockedBorrowing = Borrowing::query()
                ->with('bookCopy')
                ->lockForUpdate()
                ->findOrFail($borrowing->id);

            if ($lockedBorrowing->status !== 'borrowed') {
                throw new DomainException('Hanya peminjaman aktif yang belum terlambat yang dapat diperpanjang.');
            }

            if ($lockedBorrowing->extended_count >= 1) {
                throw new DomainException('Peminjaman ini sudah mencapai batas maksimal perpanjangan (1 kali).');
            }

            $today = today(self::TIMEZONE);
            if ($today->gt($lockedBorrowing->due_date)) {
                throw new DomainException('Peminjaman yang sudah melewati jatuh tempo tidak dapat diperpanjang.');
            }

            $hasPendingReservation = BookReservation::query()
                ->where('book_id', $lockedBorrowing->bookCopy->book_id)
                ->where('status', 'pending')
                ->exists();

            if ($hasPendingReservation) {
                throw new DomainException('Buku sedang dalam antrean reservasi anggota lain sehingga tidak dapat diperpanjang.');
            }

            $lockedBorrowing->update([
                'due_date' => $lockedBorrowing->due_date->copy()->addDays(self::LOAN_DAYS),
                'extended_count' => $lockedBorrowing->extended_count + 1,
            ]);

            return $lockedBorrowing->fresh();
        });
    }
}
