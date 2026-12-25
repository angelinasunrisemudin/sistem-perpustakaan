<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookCopy;
use App\Models\BookReservation;
use App\Models\Member;
use App\Services\ReservationService;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class BookReservationController extends Controller
{
    public function __construct(
        private readonly ReservationService $reservationService,
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('reservations.index', [
            'title' => 'Reservasi Buku',
            'reservations' => BookReservation::with(['member.user', 'book', 'bookCopy'])
                ->latest()
                ->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('reservations.create', [
            'title' => 'Tambah Reservasi',
            'members' => Member::with('user')->active()->orderBy('member_code')->get(),
            'books' => Book::orderBy('title')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => ['required', 'integer', 'exists:members,id'],
            'book_id' => ['required', 'integer', 'exists:books,id'],
            'notes' => ['nullable', 'string'],
        ], [
            'member_id.required' => 'Anggota wajib dipilih.',
            'member_id.exists' => 'Anggota yang dipilih tidak valid.',
            'book_id.required' => 'Judul buku wajib dipilih.',
            'book_id.exists' => 'Judul buku yang dipilih tidak valid.',
        ]);

        try {
            $member = Member::findOrFail($validated['member_id']);
            $book = Book::findOrFail($validated['book_id']);

            $this->reservationService->createReservation(
                member: $member,
                book: $book,
                notes: $validated['notes'] ?? null,
            );

            return redirect()->route('reservations.index')->with('success', 'Reservasi buku berhasil dibuat.');
        } catch (DomainException $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan reservasi buku. Silakan coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(BookReservation $reservation)
    {
        $reservation->load(['member.user', 'book', 'bookCopy', 'borrowing']);

        $availableCopies = $reservation->status === 'pending'
            ? BookCopy::where('book_id', $reservation->book_id)->where('status', 'available')->orderBy('inventory_code')->get()
            : collect();

        return view('reservations.show', [
            'reservation' => $reservation,
            'availableCopies' => $availableCopies,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BookReservation $reservation)
    {
        $reservation->load(['member.user', 'book', 'bookCopy']);

        return view('reservations.edit', [
            'title' => 'Edit Reservasi',
            'reservation' => $reservation,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BookReservation $reservation)
    {
        $validated = $request->validate([
            'notes' => ['nullable', 'string'],
        ]);

        try {
            $reservation->update($validated);

            return redirect()->route('reservations.index')->with('success', 'Data reservasi berhasil diperbarui.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui data reservasi. Silakan coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BookReservation $reservation)
    {
        if ($reservation->status === 'fulfilled') {
            return back()->with('error', 'Reservasi yang sudah terpenuhi tidak dapat dihapus.');
        }

        try {
            DB::transaction(function () use ($reservation) {
                $locked = BookReservation::query()->with('bookCopy')->lockForUpdate()->findOrFail($reservation->id);

                if ($locked->bookCopy && $locked->bookCopy->status === 'reserved') {
                    $locked->bookCopy->update(['status' => 'available']);
                }

                $locked->delete();
            });

            return redirect()->route('reservations.index')->with('success', 'Data reservasi berhasil dihapus.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Terjadi kesalahan saat menghapus data reservasi. Silakan coba lagi.');
        }
    }

    /**
     * Mark a pending reservation as ready for pickup with an available copy.
     */
    public function ready(Request $request, BookReservation $reservation)
    {
        $validated = $request->validate([
            'book_copy_id' => ['required', 'integer', 'exists:book_copies,id'],
        ], [
            'book_copy_id.required' => 'Eksemplar buku wajib dipilih.',
            'book_copy_id.exists' => 'Eksemplar buku tidak valid.',
        ]);

        try {
            $bookCopy = BookCopy::findOrFail($validated['book_copy_id']);
            $this->reservationService->markReady($reservation, $bookCopy);

            return redirect()->route('reservations.index')->with('success', 'Reservasi ditandai siap diambil (berlaku 48 jam).');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Terjadi kesalahan saat menyiapkan reservasi. Silakan coba lagi.');
        }
    }

    /**
     * Fulfill a ready reservation into an active borrowing.
     */
    public function fulfill(Request $request, BookReservation $reservation)
    {
        try {
            $this->reservationService->fulfillToBorrowing(
                reservation: $reservation,
                processedByUserId: (int) auth()->id(),
                notes: $request->input('notes'),
            );

            return redirect()->route('reservations.index')->with('success', 'Reservasi berhasil dipenuhi menjadi transaksi peminjaman.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Terjadi kesalahan saat memenuhi reservasi. Silakan coba lagi.');
        }
    }

    /**
     * Cancel an active reservation.
     */
    public function cancel(Request $request, BookReservation $reservation)
    {
        try {
            $this->reservationService->cancel(
                reservation: $reservation,
                notes: $request->input('notes'),
            );

            return redirect()->route('reservations.index')->with('success', 'Reservasi berhasil dibatalkan.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Terjadi kesalahan saat membatalkan reservasi. Silakan coba lagi.');
        }
    }
}
