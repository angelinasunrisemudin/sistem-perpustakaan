<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Throwable;

class AuthorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('authors.index', [
            'title' => 'Penulis',
            'authors' => Author::latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('authors.create', [
            'title' => 'Tambah Penulis',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $maxYear = (int) date('Y');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'nationality' => ['nullable', 'string', 'max:80'],
            'birth_year' => ['nullable', 'integer', 'min:1000', 'max:'.$maxYear],
            'bio' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama penulis wajib diisi.',
            'name.string' => 'Nama penulis harus berupa teks.',
            'name.max' => 'Nama penulis maksimal 150 karakter.',
            'nationality.string' => 'Kebangsaan harus berupa teks.',
            'nationality.max' => 'Kebangsaan maksimal 80 karakter.',
            'birth_year.integer' => 'Tahun lahir harus berupa angka.',
            'birth_year.min' => 'Tahun lahir minimal 1000.',
            'birth_year.max' => 'Tahun lahir maksimal '.$maxYear.'.',
            'bio.string' => 'Biografi harus berupa teks.',
        ]);

        try {
            Author::create($validated);

            return redirect()->route('authors.index')->with('success', 'Penulis berhasil ditambahkan.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan penulis. Silakan coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Author $author)
    {
        return view('authors.show', [
            'author' => $author,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Author $author)
    {
        return view('authors.edit', [
            'title' => 'Edit Penulis',
            'author' => $author,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Author $author)
    {
        $maxYear = (int) date('Y');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'nationality' => ['nullable', 'string', 'max:80'],
            'birth_year' => ['nullable', 'integer', 'min:1000', 'max:'.$maxYear],
            'bio' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama penulis wajib diisi.',
            'name.string' => 'Nama penulis harus berupa teks.',
            'name.max' => 'Nama penulis maksimal 150 karakter.',
            'nationality.string' => 'Kebangsaan harus berupa teks.',
            'nationality.max' => 'Kebangsaan maksimal 80 karakter.',
            'birth_year.integer' => 'Tahun lahir harus berupa angka.',
            'birth_year.min' => 'Tahun lahir minimal 1000.',
            'birth_year.max' => 'Tahun lahir maksimal '.$maxYear.'.',
            'bio.string' => 'Biografi harus berupa teks.',
        ]);

        try {
            $author->update($validated);

            return redirect()->route('authors.index')->with('success', 'Penulis berhasil diperbarui.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui penulis. Silakan coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Author $author)
    {
        if (class_exists(Book::class) && method_exists($author, 'books') && $author->books()->exists()) {
            return back()->with('error', 'Penulis tidak dapat dihapus karena masih digunakan oleh data buku.');
        }

        try {
            $author->delete();

            return redirect()->route('authors.index')->with('success', 'Penulis berhasil dihapus.');
        } catch (QueryException $e) {
            report($e);

            return back()->with('error', 'Penulis tidak dapat dihapus karena masih digunakan oleh data buku.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Terjadi kesalahan saat menghapus penulis. Silakan coba lagi.');
        }
    }
}
