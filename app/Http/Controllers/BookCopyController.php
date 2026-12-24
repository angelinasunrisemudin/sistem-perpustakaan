<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookCopy;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Throwable;

class BookCopyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('book_copies.index', [
            'title' => 'Eksemplar Buku',
            'bookCopies' => BookCopy::with('book')->latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('book_copies.create', [
            'title' => 'Tambah Eksemplar Buku',
            'books' => Book::orderBy('title')->get(),
            'suggestedCode' => $this->formatInventoryCode((int) date('Y'), $this->nextSequenceNumber((int) date('Y'))),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $quantity = (int) $request->input('quantity', 1);

        $validated = $request->validate([
            'book_id' => ['required', 'integer', 'exists:books,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:100'],
            'inventory_code' => [
                Rule::requiredIf($quantity <= 1),
                'nullable',
                'string',
                'max:50',
                'unique:book_copies,inventory_code',
            ],
            'condition' => ['required', Rule::in(array_keys(BookCopy::CONDITIONS))],
            'status' => ['required', Rule::in(array_keys(BookCopy::STATUSES))],
            'acquired_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ], [
            'book_id.required' => 'Judul buku wajib dipilih.',
            'book_id.exists' => 'Judul buku yang dipilih tidak valid.',
            'quantity.integer' => 'Jumlah eksemplar harus berupa angka.',
            'quantity.min' => 'Jumlah eksemplar minimal 1.',
            'quantity.max' => 'Jumlah eksemplar maksimal 100 per batch.',
            'inventory_code.required' => 'Kode inventaris wajib diisi.',
            'inventory_code.max' => 'Kode inventaris maksimal 50 karakter.',
            'inventory_code.unique' => 'Kode inventaris sudah digunakan.',
            'condition.required' => 'Kondisi buku wajib dipilih.',
            'condition.in' => 'Kondisi buku tidak valid.',
            'status.required' => 'Status eksemplar wajib dipilih.',
            'status.in' => 'Status eksemplar tidak valid.',
            'acquired_date.date' => 'Format tanggal perolehan tidak valid.',
        ]);

        try {
            $count = (int) ($validated['quantity'] ?? 1);

            DB::transaction(function () use ($validated, $count) {
                $year = (int) date('Y');
                $nextSequence = $this->nextSequenceNumber($year);

                for ($i = 0; $i < $count; $i++) {
                    $code = $count === 1 && ! empty($validated['inventory_code'])
                        ? $validated['inventory_code']
                        : $this->formatInventoryCode($year, $nextSequence + $i);

                    BookCopy::create([
                        'book_id' => $validated['book_id'],
                        'inventory_code' => $code,
                        'condition' => $validated['condition'],
                        'status' => $validated['status'],
                        'acquired_date' => $validated['acquired_date'] ?? null,
                        'notes' => $validated['notes'] ?? null,
                    ]);
                }
            });

            $message = $count > 1
                ? "{$count} eksemplar buku berhasil ditambahkan."
                : 'Eksemplar buku berhasil ditambahkan.';

            return redirect()->route('book-copies.index')->with('success', $message);
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan eksemplar buku. Silakan coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(BookCopy $bookCopy)
    {
        $bookCopy->load('book');

        return view('book_copies.show', [
            'bookCopy' => $bookCopy,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BookCopy $bookCopy)
    {
        return view('book_copies.edit', [
            'title' => 'Edit Eksemplar Buku',
            'bookCopy' => $bookCopy,
            'books' => Book::orderBy('title')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BookCopy $bookCopy)
    {
        $validated = $request->validate([
            'book_id' => ['required', 'integer', 'exists:books,id'],
            'inventory_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('book_copies', 'inventory_code')->ignore($bookCopy->id),
            ],
            'condition' => ['required', Rule::in(array_keys(BookCopy::CONDITIONS))],
            'status' => ['required', Rule::in(array_keys(BookCopy::STATUSES))],
            'acquired_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ], [
            'book_id.required' => 'Judul buku wajib dipilih.',
            'book_id.exists' => 'Judul buku yang dipilih tidak valid.',
            'inventory_code.required' => 'Kode inventaris wajib diisi.',
            'inventory_code.max' => 'Kode inventaris maksimal 50 karakter.',
            'inventory_code.unique' => 'Kode inventaris sudah digunakan.',
            'condition.required' => 'Kondisi buku wajib dipilih.',
            'condition.in' => 'Kondisi buku tidak valid.',
            'status.required' => 'Status eksemplar wajib dipilih.',
            'status.in' => 'Status eksemplar tidak valid.',
            'acquired_date.date' => 'Format tanggal perolehan tidak valid.',
        ]);

        if ($bookCopy->status === 'borrowed' && $validated['status'] !== 'borrowed') {
            return back()
                ->withInput()
                ->with('error', 'Status eksemplar yang sedang dipinjam tidak dapat diubah secara langsung.');
        }

        try {
            $bookCopy->update($validated);

            return redirect()->route('book-copies.index')->with('success', 'Eksemplar buku berhasil diperbarui.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui eksemplar buku. Silakan coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BookCopy $bookCopy)
    {
        if ($bookCopy->status === 'borrowed') {
            return back()->with('error', 'Eksemplar tidak dapat dihapus karena sedang dipinjam.');
        }

        try {
            $bookCopy->delete();

            return redirect()->route('book-copies.index')->with('success', 'Eksemplar buku berhasil dihapus.');
        } catch (QueryException $e) {
            report($e);

            return back()->with('error', 'Eksemplar tidak dapat dihapus karena masih terhubung dengan data lain.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Terjadi kesalahan saat menghapus eksemplar buku. Silakan coba lagi.');
        }
    }

    /**
     * Determine the next sequential inventory number for the given year.
     */
    private function nextSequenceNumber(int $year): int
    {
        $prefix = "INV-{$year}-";
        $codes = BookCopy::where('inventory_code', 'like', "{$prefix}%")->pluck('inventory_code');

        $max = 0;
        foreach ($codes as $code) {
            if (preg_match('/^INV-\d{4}-(\d+)$/', $code, $matches)) {
                $num = (int) $matches[1];
                if ($num > $max) {
                    $max = $num;
                }
            }
        }

        return $max + 1;
    }

    private function formatInventoryCode(int $year, int $sequence): string
    {
        return sprintf('INV-%d-%04d', $year, $sequence);
    }
}
