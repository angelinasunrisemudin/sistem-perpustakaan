<?php

namespace App\Http\Controllers;

use App\Models\BookCopy;
use App\Models\Borrowing;
use App\Models\Member;
use App\Services\BorrowingService;
use DomainException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class BorrowingController extends Controller
{
    public function __construct(
        private readonly BorrowingService $borrowingService,
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('borrowings.index', [
            'title' => 'Peminjaman Buku',
            'borrowings' => Borrowing::with(['member.user', 'bookCopy.book', 'processor', 'fines'])
                ->latest()
                ->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('borrowings.create', [
            'title' => 'Tambah Peminjaman',
            'members' => Member::with('user')->active()->orderBy('member_code')->get(),
            'bookCopies' => BookCopy::with('book')->where('status', 'available')->orderBy('inventory_code')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => ['required', 'integer', 'exists:members,id'],
            'book_copy_id' => ['required', 'integer', 'exists:book_copies,id'],
            'notes' => ['nullable', 'string'],
        ], [
            'member_id.required' => 'Anggota wajib dipilih.',
            'member_id.exists' => 'Anggota yang dipilih tidak valid.',
            'book_copy_id.required' => 'Eksemplar buku wajib dipilih.',
            'book_copy_id.exists' => 'Eksemplar buku yang dipilih tidak valid.',
        ]);

        try {
            $member = Member::findOrFail($validated['member_id']);
            $bookCopy = BookCopy::findOrFail($validated['book_copy_id']);

            $this->borrowingService->borrow(
                member: $member,
                bookCopy: $bookCopy,
                processedByUserId: (int) auth()->id(),
                notes: $validated['notes'] ?? null,
            );

            return redirect()->route('borrowings.index')->with('success', 'Transaksi peminjaman berhasil dicatat.');
        } catch (DomainException $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan transaksi peminjaman. Silakan coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Borrowing $borrowing)
    {
        $borrowing->load(['member.user', 'bookCopy.book', 'processor', 'reservation', 'fines']);

        return view('borrowings.show', [
            'borrowing' => $borrowing,
        ]);
    }

    /**
     * Display a printable receipt for the specified borrowing.
     */
    public function receipt(Borrowing $borrowing)
    {
        $user = auth()->user();

        if (! $user) {
            abort(403);
        }

        if (! in_array($user->role, ['Admin', 'Pustakawan'], true)) {
            $member = $user->member;

            if (! $member || (int) $borrowing->member_id !== (int) $member->id) {
                abort(403, 'Anda tidak memiliki akses untuk mencetak struk peminjaman ini.');
            }
        }

        $borrowing->load(['member.user', 'bookCopy.book', 'processor', 'fines']);

        return view('borrowings.receipt', [
            'borrowing' => $borrowing,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Borrowing $borrowing)
    {
        $borrowing->load(['member.user', 'bookCopy.book']);

        return view('borrowings.edit', [
            'title' => 'Edit Peminjaman',
            'borrowing' => $borrowing,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Borrowing $borrowing)
    {
        $validated = $request->validate([
            'due_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ], [
            'due_date.required' => 'Tanggal jatuh tempo wajib diisi.',
            'due_date.date' => 'Format tanggal jatuh tempo tidak valid.',
        ]);

        try {
            $borrowing->update($validated);

            return redirect()->route('borrowings.index')->with('success', 'Data peminjaman berhasil diperbarui.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui data peminjaman. Silakan coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Borrowing $borrowing)
    {
        if ($borrowing->isActive()) {
            return back()->with('error', 'Peminjaman yang masih aktif tidak dapat dihapus.');
        }

        try {
            $borrowing->delete();

            return redirect()->route('borrowings.index')->with('success', 'Data peminjaman berhasil dihapus.');
        } catch (QueryException $e) {
            report($e);

            return back()->with('error', 'Data peminjaman tidak dapat dihapus karena masih terhubung dengan data lain.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Terjadi kesalahan saat menghapus data peminjaman. Silakan coba lagi.');
        }
    }

    /**
     * Process book return for a borrowing.
     */
    public function returnBook(Request $request, Borrowing $borrowing)
    {
        $validated = $request->validate([
            'return_condition' => ['required', Rule::in(array_keys(Borrowing::RETURN_CONDITIONS))],
            'condition_fine_amount' => ['nullable', 'integer', 'min:0'],
            'notes' => ['nullable', 'string'],
        ], [
            'return_condition.required' => 'Kondisi pengembalian wajib dipilih.',
            'return_condition.in' => 'Kondisi pengembalian tidak valid.',
            'condition_fine_amount.integer' => 'Nominal denda kondisi harus berupa angka.',
            'condition_fine_amount.min' => 'Nominal denda kondisi tidak boleh negatif.',
        ]);

        try {
            $this->borrowingService->returnBook(
                borrowing: $borrowing,
                returnCondition: $validated['return_condition'],
                notes: $validated['notes'] ?? null,
                conditionFineAmount: isset($validated['condition_fine_amount']) ? (int) $validated['condition_fine_amount'] : null,
            );

            return redirect()->route('borrowings.index')->with('success', 'Pengembalian buku berhasil diproses.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Terjadi kesalahan saat memproses pengembalian buku. Silakan coba lagi.');
        }
    }

    /**
     * Extend borrowing due date by 7 days.
     */
    public function extend(Borrowing $borrowing)
    {
        try {
            $this->borrowingService->extend($borrowing);

            return redirect()->route('borrowings.index')->with('success', 'Masa peminjaman berhasil diperpanjang 7 hari.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Terjadi kesalahan saat memperpanjang peminjaman. Silakan coba lagi.');
        }
    }
}
