<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Publisher;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class PublisherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('publishers.index', [
            'title' => 'Penerbit',
            'publishers' => Publisher::latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('publishers.create', [
            'title' => 'Tambah Penerbit',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150', 'unique:publishers,name'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:120'],
            'website' => ['nullable', 'url', 'max:255'],
        ], [
            'name.required' => 'Nama penerbit wajib diisi.',
            'name.string' => 'Nama penerbit harus berupa teks.',
            'name.max' => 'Nama penerbit maksimal 150 karakter.',
            'name.unique' => 'Nama penerbit sudah terdaftar.',
            'address.string' => 'Alamat harus berupa teks.',
            'phone.string' => 'Nomor telepon harus berupa teks.',
            'phone.max' => 'Nomor telepon maksimal 30 karakter.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 120 karakter.',
            'website.url' => 'Format URL website tidak valid (gunakan http:// atau https://).',
            'website.max' => 'Website maksimal 255 karakter.',
        ]);

        try {
            Publisher::create($validated);

            return redirect()->route('publishers.index')->with('success', 'Penerbit berhasil ditambahkan.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan penerbit. Silakan coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Publisher $publisher)
    {
        return view('publishers.show', [
            'publisher' => $publisher,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Publisher $publisher)
    {
        return view('publishers.edit', [
            'title' => 'Edit Penerbit',
            'publisher' => $publisher,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Publisher $publisher)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150', Rule::unique('publishers', 'name')->ignore($publisher->id)],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:120'],
            'website' => ['nullable', 'url', 'max:255'],
        ], [
            'name.required' => 'Nama penerbit wajib diisi.',
            'name.string' => 'Nama penerbit harus berupa teks.',
            'name.max' => 'Nama penerbit maksimal 150 karakter.',
            'name.unique' => 'Nama penerbit sudah terdaftar.',
            'address.string' => 'Alamat harus berupa teks.',
            'phone.string' => 'Nomor telepon harus berupa teks.',
            'phone.max' => 'Nomor telepon maksimal 30 karakter.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 120 karakter.',
            'website.url' => 'Format URL website tidak valid (gunakan http:// atau https://).',
            'website.max' => 'Website maksimal 255 karakter.',
        ]);

        try {
            $publisher->update($validated);

            return redirect()->route('publishers.index')->with('success', 'Penerbit berhasil diperbarui.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui penerbit. Silakan coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Publisher $publisher)
    {
        if (class_exists(Book::class) && method_exists($publisher, 'books') && $publisher->books()->exists()) {
            return back()->with('error', 'Penerbit tidak dapat dihapus karena masih digunakan oleh data buku.');
        }

        try {
            $publisher->delete();

            return redirect()->route('publishers.index')->with('success', 'Penerbit berhasil dihapus.');
        } catch (QueryException $e) {
            report($e);

            return back()->with('error', 'Penerbit tidak dapat dihapus karena masih digunakan oleh data buku.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Terjadi kesalahan saat menghapus penerbit. Silakan coba lagi.');
        }
    }
}
