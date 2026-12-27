<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Fine;
use App\Services\FineService;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class FineController extends Controller
{
    public function __construct(
        private readonly FineService $fineService,
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('fines.index', [
            'title' => 'Denda Perpustakaan',
            'fines' => Fine::with(['borrowing.bookCopy.book', 'member.user', 'paidBy'])
                ->latest()
                ->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('fines.create', [
            'title' => 'Tambah Denda',
            'borrowings' => Borrowing::with(['member.user', 'bookCopy.book'])->latest()->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'borrowing_id' => ['required', 'integer', 'exists:borrowings,id'],
            'fine_type' => ['required', Rule::in(array_keys(Fine::TYPES))],
            'late_days' => ['nullable', 'integer', 'min:0'],
            'daily_rate' => ['nullable', 'integer', 'min:0'],
            'amount' => ['required', 'integer', 'min:1000'],
            'notes' => ['nullable', 'string'],
        ], [
            'borrowing_id.required' => 'Transaksi peminjaman wajib dipilih.',
            'borrowing_id.exists' => 'Transaksi peminjaman tidak valid.',
            'fine_type.required' => 'Jenis denda wajib dipilih.',
            'fine_type.in' => 'Jenis denda tidak valid.',
            'amount.required' => 'Nominal denda wajib diisi.',
            'amount.integer' => 'Nominal denda harus berupa angka.',
            'amount.min' => 'Nominal denda minimal Rp 1.000.',
        ]);

        try {
            $borrowing = Borrowing::findOrFail($validated['borrowing_id']);

            Fine::create([
                'borrowing_id' => $borrowing->id,
                'member_id' => $borrowing->member_id,
                'fine_type' => $validated['fine_type'],
                'late_days' => (int) ($validated['late_days'] ?? 0),
                'daily_rate' => (int) ($validated['daily_rate'] ?? FineService::DEFAULT_DAILY_RATE),
                'amount' => (int) $validated['amount'],
                'status' => 'unpaid',
                'notes' => $validated['notes'] ?? null,
            ]);

            return redirect()->route('fines.index')->with('success', 'Data denda berhasil ditambahkan.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan data denda. Silakan coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Fine $fine)
    {
        $fine->load(['borrowing.bookCopy.book', 'member.user', 'paidBy']);

        return view('fines.show', [
            'fine' => $fine,
        ]);
    }

    /**
     * Display a printable receipt for the specified fine.
     */
    public function receipt(Fine $fine)
    {
        $user = auth()->user();

        if (! $user) {
            abort(403);
        }

        if (! in_array($user->role, ['Admin', 'Pustakawan'], true)) {
            $member = $user->member;

            if (! $member || (int) $fine->member_id !== (int) $member->id) {
                abort(403, 'Anda tidak memiliki akses untuk mencetak struk denda ini.');
            }
        }

        $fine->load(['borrowing.bookCopy.book', 'member.user', 'paidBy']);

        return view('fines.receipt', [
            'fine' => $fine,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Fine $fine)
    {
        $fine->load(['borrowing.bookCopy.book', 'member.user']);

        return view('fines.edit', [
            'title' => 'Edit Denda',
            'fine' => $fine,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Fine $fine)
    {
        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:1000'],
            'notes' => ['nullable', 'string'],
        ], [
            'amount.required' => 'Nominal denda wajib diisi.',
            'amount.integer' => 'Nominal denda harus berupa angka.',
            'amount.min' => 'Nominal denda minimal Rp 1.000.',
        ]);

        if ($fine->status !== 'unpaid') {
            return back()
                ->withInput()
                ->with('error', 'Denda yang sudah lunas atau dibebaskan tidak dapat diubah.');
        }

        try {
            $fine->update($validated);

            return redirect()->route('fines.index')->with('success', 'Data denda berhasil diperbarui.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui data denda. Silakan coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Fine $fine)
    {
        try {
            $fine->delete();

            return redirect()->route('fines.index')->with('success', 'Data denda berhasil dihapus.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Terjadi kesalahan saat menghapus data denda. Silakan coba lagi.');
        }
    }

    /**
     * Mark a fine as paid.
     */
    public function pay(Request $request, Fine $fine)
    {
        $validated = $request->validate([
            'notes' => ['nullable', 'string'],
        ]);

        try {
            $this->fineService->markAsPaid(
                fine: $fine,
                paidByUserId: (int) auth()->id(),
                notes: $validated['notes'] ?? null,
            );

            return redirect()->route('fines.index')->with('success', 'Pembayaran denda berhasil dicatat.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Terjadi kesalahan saat memproses pembayaran denda. Silakan coba lagi.');
        }
    }

    /**
     * Waive a fine with a reason.
     */
    public function waive(Request $request, Fine $fine)
    {
        $validated = $request->validate([
            'notes' => ['required', 'string', 'max:500'],
        ], [
            'notes.required' => 'Alasan pembebasan denda wajib diisi.',
            'notes.max' => 'Alasan pembebasan denda maksimal 500 karakter.',
        ]);

        try {
            $this->fineService->waive(
                fine: $fine,
                userId: (int) auth()->id(),
                reason: $validated['notes'],
            );

            return redirect()->route('fines.index')->with('success', 'Denda berhasil dibebaskan.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Terjadi kesalahan saat membebaskan denda. Silakan coba lagi.');
        }
    }
}
