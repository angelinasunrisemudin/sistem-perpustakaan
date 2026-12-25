<?php

namespace App\Services;

use App\Models\Book;
use App\Models\BookCopy;
use App\Models\BookReservation;
use App\Models\Borrowing;
use App\Models\Member;
use DomainException;
use Illuminate\Support\Facades\DB;

class ReservationService
{
    public const TIMEZONE = 'Asia/Makassar';

    public const READY_EXPIRES_HOURS = 48;

    public function __construct(
        private readonly BorrowingService $borrowingService,
    ) {}

    public function createReservation(Member $member, Book $book, ?string $notes = null): BookReservation
    {
        return DB::transaction(function () use ($member, $book, $notes) {
            $lockedMember = Member::query()->lockForUpdate()->findOrFail($member->id);

            $today = today(self::TIMEZONE);
            if ($lockedMember->status !== 'active' || ($lockedMember->expired_date !== null && $lockedMember->expired_date->lt($today))) {
                throw new DomainException('Anggota tidak aktif atau sedang ditangguhkan sehingga tidak dapat membuat reservasi.');
            }

            if ($lockedMember->fines()->where('status', 'unpaid')->exists()) {
                throw new DomainException('Anggota masih memiliki denda yang belum lunas.');
            }

            $hasActiveReservation = BookReservation::query()
                ->where('member_id', $lockedMember->id)
                ->where('book_id', $book->id)
                ->whereIn('status', ['pending', 'ready'])
                ->exists();

            if ($hasActiveReservation) {
                throw new DomainException('Anggota sudah memiliki reservasi aktif untuk buku ini.');
            }

            $now = now(self::TIMEZONE);

            return BookReservation::create([
                'reservation_code' => BookReservation::generateReservationCode($now),
                'member_id' => $lockedMember->id,
                'book_id' => $book->id,
                'reserved_at' => $now,
                'status' => 'pending',
                'notes' => $notes,
            ]);
        });
    }

    public function markReady(BookReservation $reservation, BookCopy $bookCopy): BookReservation
    {
        return DB::transaction(function () use ($reservation, $bookCopy) {
            $lockedReservation = BookReservation::query()->lockForUpdate()->findOrFail($reservation->id);
            $lockedCopy = BookCopy::query()->lockForUpdate()->findOrFail($bookCopy->id);

            if ($lockedReservation->status !== 'pending') {
                throw new DomainException('Hanya reservasi berstatus menunggu yang dapat ditandai siap diambil.');
            }

            if ($lockedCopy->book_id !== $lockedReservation->book_id) {
                throw new DomainException('Eksemplar buku tidak sesuai dengan judul buku yang direservasi.');
            }

            if ($lockedCopy->status !== 'available') {
                throw new DomainException('Eksemplar buku harus berstatus tersedia.');
            }

            $lockedCopy->update(['status' => 'reserved']);

            $lockedReservation->update([
                'book_copy_id' => $lockedCopy->id,
                'status' => 'ready',
                'expires_at' => now(self::TIMEZONE)->addHours(self::READY_EXPIRES_HOURS),
            ]);

            return $lockedReservation->fresh(['member.user', 'book', 'bookCopy']);
        });
    }

    public function fulfillToBorrowing(
        BookReservation $reservation,
        int $processedByUserId,
        ?string $notes = null,
    ): Borrowing {
        return DB::transaction(function () use ($reservation, $processedByUserId, $notes) {
            $lockedReservation = BookReservation::query()
                ->with(['member', 'bookCopy'])
                ->lockForUpdate()
                ->findOrFail($reservation->id);

            if ($lockedReservation->status !== 'ready' || ! $lockedReservation->bookCopy) {
                throw new DomainException('Reservasi belum berstatus siap diambil atau belum memiliki eksemplar.');
            }

            if ($lockedReservation->expires_at !== null && $lockedReservation->expires_at->lte(now(self::TIMEZONE))) {
                throw new DomainException('Reservasi sudah melewati batas waktu pengambilan.');
            }

            $borrowing = $this->borrowingService->borrow(
                $lockedReservation->member,
                $lockedReservation->bookCopy,
                $processedByUserId,
                $lockedReservation,
                $notes,
            );

            $lockedReservation->update(['status' => 'fulfilled']);

            return $borrowing;
        });
    }

    public function cancel(BookReservation $reservation, ?string $notes = null): BookReservation
    {
        return DB::transaction(function () use ($reservation, $notes) {
            $lockedReservation = BookReservation::query()
                ->with('bookCopy')
                ->lockForUpdate()
                ->findOrFail($reservation->id);

            if (! in_array($lockedReservation->status, ['pending', 'ready'], true)) {
                throw new DomainException('Reservasi ini tidak dapat dibatalkan.');
            }

            if ($lockedReservation->bookCopy && $lockedReservation->bookCopy->status === 'reserved') {
                $lockedReservation->bookCopy->update(['status' => 'available']);
            }

            $lockedReservation->update([
                'status' => 'cancelled',
                'notes' => $notes !== null && $notes !== '' ? $notes : $lockedReservation->notes,
            ]);

            return $lockedReservation->fresh();
        });
    }

    public function expireOverdueReservations(): int
    {
        return DB::transaction(function () {
            $now = now(self::TIMEZONE);

            $expiredReservations = BookReservation::query()
                ->with('bookCopy')
                ->where('status', 'ready')
                ->whereNotNull('expires_at')
                ->where('expires_at', '<=', $now)
                ->lockForUpdate()
                ->get();

            $count = 0;
            foreach ($expiredReservations as $reservation) {
                if ($reservation->bookCopy && $reservation->bookCopy->status === 'reserved') {
                    $reservation->bookCopy->update(['status' => 'available']);
                }

                $reservation->update(['status' => 'expired']);
                $count++;
            }

            return $count;
        });
    }
}
