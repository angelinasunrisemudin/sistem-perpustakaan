<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Models\BookReservation;
use App\Models\BookReview;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Publisher;
use Illuminate\Http\Request;
use Throwable;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $categoryId = $request->query('category_id');
        $authorId = $request->query('author_id');
        $publisherId = $request->query('publisher_id');

        $books = Book::query()
            ->with(['category', 'author', 'publisher'])
            ->withCopyCounts()
            ->withAvg('visibleReviews as average_rating', 'rating')
            ->withCount('visibleReviews as visible_reviews_count')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('isbn', 'like', "%{$search}%");
                });
            })
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->when($authorId, fn ($query) => $query->where('author_id', $authorId))
            ->when($publisherId, fn ($query) => $query->where('publisher_id', $publisherId))
            ->orderBy('title')
            ->paginate(12)
            ->withQueryString();

        return view('catalog.index', [
            'title' => 'Katalog Buku',
            'books' => $books,
            'categories' => Category::orderBy('name')->get(),
            'authors' => Author::orderBy('name')->get(),
            'publishers' => Publisher::orderBy('name')->get(),
            'filters' => [
                'q' => $search,
                'category_id' => $categoryId,
                'author_id' => $authorId,
                'publisher_id' => $publisherId,
            ],
        ]);
    }

    public function show(Book $book)
    {
        $book->load([
            'category',
            'author',
            'publisher',
            'copies' => fn ($query) => $query->orderBy('inventory_code'),
            'visibleReviews' => fn ($query) => $query->with('member.user')->latest(),
        ])->loadCount([
            'copies',
            'copies as available_copies_count' => fn ($query) => $query->where('status', 'available'),
            'visibleReviews as visible_reviews_count',
        ])->loadAvg('visibleReviews as average_rating', 'rating');

        $member = auth()->user()?->member;
        $hasBorrowed = false;
        $existingReview = null;
        $activeReservation = null;

        if ($member) {
            $hasBorrowed = Borrowing::query()
                ->where('member_id', $member->id)
                ->whereHas('bookCopy', fn ($query) => $query->where('book_id', $book->id))
                ->exists();

            $existingReview = BookReview::query()
                ->where('book_id', $book->id)
                ->where('member_id', $member->id)
                ->first();

            $activeReservation = BookReservation::query()
                ->where('book_id', $book->id)
                ->where('member_id', $member->id)
                ->whereIn('status', ['pending', 'ready'])
                ->first();
        }

        return view('catalog.show', [
            'title' => $book->title,
            'book' => $book,
            'member' => $member,
            'hasBorrowed' => $hasBorrowed,
            'existingReview' => $existingReview,
            'activeReservation' => $activeReservation,
        ]);
    }

    public function storeReview(Request $request, Book $book)
    {
        $member = auth()->user()?->member;

        if (! $member) {
            abort(403, 'Hanya anggota terdaftar yang dapat memberikan ulasan.');
        }

        $hasBorrowed = Borrowing::query()
            ->where('member_id', $member->id)
            ->whereHas('bookCopy', fn ($query) => $query->where('book_id', $book->id))
            ->exists();

        if (! $hasBorrowed) {
            abort(403, 'Anda hanya dapat mengulas buku yang pernah Anda pinjam.');
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'review' => ['nullable', 'string', 'max:2000'],
        ], [
            'rating.required' => 'Rating wajib dipilih.',
            'rating.integer' => 'Rating harus berupa angka.',
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
            'review.max' => 'Ulasan maksimal 2000 karakter.',
        ]);

        try {
            BookReview::updateOrCreate(
                [
                    'book_id' => $book->id,
                    'member_id' => $member->id,
                ],
                [
                    'rating' => (int) $validated['rating'],
                    'review' => $validated['review'] ?? null,
                ]
            );

            return redirect()->route('catalog.show', $book->slug)
                ->with('success', 'Ulasan Anda berhasil disimpan.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan ulasan. Silakan coba lagi.');
        }
    }
}
