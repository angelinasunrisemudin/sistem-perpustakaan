<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookReservation;
use App\Models\Borrowing;
use App\Models\Fine;
use App\Services\ReservationService;
use DomainException;
use Illuminate\Http\Request;
use Throwable;

class MemberPortalController extends Controller
{
    public function __construct(
        private readonly ReservationService $reservationService,
    ) {}

    public function borrowings()
    {
        $member = auth()->user()?->member;

        $activeBorrowings = collect();
        $historyBorrowings = collect();

        if ($member) {
            $activeBorrowings = Borrowing::query()
                ->with(['bookCopy.book.author', 'bookCopy.book.category'])
                ->where('member_id', $member->id)
                ->whereIn('status', ['borrowed', 'overdue'])
                ->orderBy('due_date')
                ->get();

            $historyBorrowings = Borrowing::query()
                ->with(['bookCopy.book.author'])
                ->where('member_id', $member->id)
                ->whereNotIn('status', ['borrowed', 'overdue'])
                ->latest('borrowed_at')
                ->get();
        }

        return view('portal.borrowings', [
            'title' => 'Peminjaman Saya',
            'member' => $member,
            'activeBorrowings' => $activeBorrowings,
            'historyBorrowings' => $historyBorrowings,
            'todayWita' => today('Asia/Makassar'),
        ]);
    }

    public function fines()
    {
        $member = auth()->user()?->member;

        $fines = collect();
        $totalUnpaid = 0;
        $totalPaid = 0;

        if ($member) {
            $fines = Fine::query()
                ->with(['borrowing.bookCopy.book'])
                ->where('member_id', $member->id)
                ->latest()
                ->get();

            $totalUnpaid = $fines->where('status', 'unpaid')->sum('amount');
            $totalPaid = $fines->where('status', 'paid')->sum('amount');
        }

        return view('portal.fines', [
            'title' => 'Denda Saya',
            'member' => $member,
            'fines' => $fines,
            'totalUnpaid' => $totalUnpaid,
            'totalPaid' => $totalPaid,
        ]);
    }

    public function reservations()
    {
        $member = auth()->user()?->member;

        $reservations = collect();

        if ($member) {
            $reservations = BookReservation::query()
                ->with(['book.author', 'bookCopy'])
                ->where('member_id', $member->id)
                ->latest('reserved_at')
                ->get();
        }

        return view('portal.reservations', [
            'title' => 'Reservasi Saya',
            'member' => $member,
            'reservations' => $reservations,
            'books' => Book::orderBy('title')->get(),
        ]);
    }

    public function storeReservation(Request $request)
    {
        $member = auth()->user()?->member;

        if (! $member) {
            abort(403, 'Profil anggota tidak ditemukan.');
        }

        $validated = $request->validate([
            'book_id' => ['required', 'integer', 'exists:books,id'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'book_id.required' => 'Judul buku wajib dipilih.',
            'book_id.exists' => 'Judul buku yang dipilih tidak valid.',
            'notes.max' => 'Catatan maksimal 500 karakter.',
        ]);

        try {
            $book = Book::findOrFail($validated['book_id']);

            $this->reservationService->createReservation(
                member: $member,
                book: $book,
                notes: $validated['notes'] ?? null,
            );

            return redirect()->route('member.reservations.index')
                ->with('success', 'Reservasi buku berhasil diajukan.');
        } catch (DomainException $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat mengajukan reservasi. Silakan coba lagi.');
        }
    }

    public function cancelReservation(BookReservation $reservation)
    {
        $member = auth()->user()?->member;

        if (! $member || $reservation->member_id !== $member->id) {
            abort(403, 'Anda tidak memiliki izin untuk membatalkan reservasi ini.');
        }

        try {
            $this->reservationService->cancel($reservation, 'Dibatalkan oleh anggota.');

            return redirect()->route('member.reservations.index')
                ->with('success', 'Reservasi berhasil dibatalkan.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Terjadi kesalahan saat membatalkan reservasi. Silakan coba lagi.');
        }
    }
}
