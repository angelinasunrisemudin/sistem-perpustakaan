<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::with(['category', 'author', 'publisher'])
            ->withCopyCounts()
            ->latest()
            ->get();

        return view('books.index', [
            'title' => 'Data Buku',
            'books' => $books,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('books.create', [
            'title' => 'Tambah Buku',
            ...$this->formOptions(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->validateBook($request);

        try {
            $validated['slug'] = $this->generateUniqueSlug($validated['title']);

            if ($request->hasFile('cover_image')) {
                $validated['cover_image'] = $request->file('cover_image')->store('books', 'public');
            }

            Book::create($validated);

            return redirect()->route('books.index')->with('success', 'Data buku berhasil ditambahkan.');
        } catch (Throwable $e) {
            report($e);

            if (is_string($validated['cover_image'] ?? null)) {
                Storage::disk('public')->delete($validated['cover_image']);
            }

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan data buku. Silakan coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        $book->load(['category', 'author', 'publisher'])
            ->loadCount([
                'copies',
                'copies as available_copies_count' => fn ($query) => $query->where('status', 'available'),
            ]);

        return view('books.show', [
            'book' => $book,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        return view('books.edit', [
            'title' => 'Edit Buku',
            'book' => $book,
            ...$this->formOptions(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        $validated = $this->validateBook($request, $book);

        try {
            $oldCover = $book->cover_image;
            $validated['slug'] = $this->generateUniqueSlug($validated['title'], $book->id);

            if ($request->hasFile('cover_image')) {
                $validated['cover_image'] = $request->file('cover_image')->store('books', 'public');
            }

            $book->update($validated);

            if ($request->hasFile('cover_image') && $oldCover) {
                Storage::disk('public')->delete($oldCover);
            }

            return redirect()->route('books.index')->with('success', 'Data buku berhasil diperbarui.');
        } catch (Throwable $e) {
            report($e);

            if (is_string($validated['cover_image'] ?? null)) {
                Storage::disk('public')->delete($validated['cover_image']);
            }

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui data buku. Silakan coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        if ($book->copies()->whereIn('status', ['borrowed', 'reserved'])->exists()) {
            return back()->with('error', 'Buku tidak dapat dihapus karena masih memiliki eksemplar yang sedang dipinjam atau direservasi.');
        }

        try {
            $coverImage = $book->cover_image;

            $book->delete();

            if ($coverImage) {
                Storage::disk('public')->delete($coverImage);
            }

            return redirect()->route('books.index')->with('success', 'Data buku berhasil dihapus.');
        } catch (QueryException $e) {
            report($e);

            return back()->with('error', 'Buku tidak dapat dihapus karena masih terhubung dengan data lain.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Terjadi kesalahan saat menghapus data buku. Silakan coba lagi.');
        }
    }

    /**
     * Validate book request payload for store and update.
     *
     * @return array<string, mixed>
     */
    private function validateBook(Request $request, ?Book $book = null): array
    {
        $maxYear = (int) date('Y') + 1;
        $isbnRule = Rule::unique('books', 'isbn');
        if ($book) {
            $isbnRule->ignore($book->id);
        }

        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'author_id' => ['required', 'integer', 'exists:authors,id'],
            'publisher_id' => ['required', 'integer', 'exists:publishers,id'],
            'isbn' => ['nullable', 'string', 'max:20', $isbnRule],
            'publication_year' => ['nullable', 'integer', 'min:1000', "max:{$maxYear}"],
            'pages' => ['nullable', 'integer', 'min:1', 'max:50000'],
            'language' => ['required', 'string', 'max:50'],
            'shelf_location' => ['nullable', 'string', 'max:50'],
            'synopsis' => ['nullable', 'string'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
        ], [
            'title.required' => 'Judul buku wajib diisi.',
            'title.string' => 'Judul buku harus berupa teks.',
            'title.max' => 'Judul buku maksimal 255 karakter.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'author_id.required' => 'Penulis wajib dipilih.',
            'author_id.exists' => 'Penulis yang dipilih tidak valid.',
            'publisher_id.required' => 'Penerbit wajib dipilih.',
            'publisher_id.exists' => 'Penerbit yang dipilih tidak valid.',
            'isbn.max' => 'ISBN maksimal 20 karakter.',
            'isbn.unique' => 'ISBN sudah terdaftar pada buku lain.',
            'publication_year.integer' => 'Tahun terbit harus berupa angka.',
            'publication_year.min' => 'Tahun terbit minimal 1000.',
            'publication_year.max' => "Tahun terbit maksimal {$maxYear}.",
            'pages.integer' => 'Jumlah halaman harus berupa angka.',
            'pages.min' => 'Jumlah halaman minimal 1.',
            'pages.max' => 'Jumlah halaman maksimal 50.000.',
            'language.required' => 'Bahasa wajib diisi.',
            'language.max' => 'Bahasa maksimal 50 karakter.',
            'shelf_location.max' => 'Lokasi rak maksimal 50 karakter.',
            'cover_image.image' => 'Sampul buku harus berupa file gambar.',
            'cover_image.mimes' => 'Format sampul buku harus JPG, JPEG, PNG, atau WEBP.',
            'cover_image.max' => 'Ukuran sampul buku maksimal 1MB.',
        ]);
    }

    /**
     * Load select options for book forms.
     *
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        return [
            'categories' => Category::orderBy('name')->get(),
            'authors' => Author::orderBy('name')->get(),
            'publishers' => Publisher::orderBy('name')->get(),
        ];
    }

    /**
     * Generate a unique slug from the given title.
     */
    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title) ?: 'buku';
        $slug = $baseSlug;
        $counter = 2;

        while (
            Book::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
