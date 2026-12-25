<?php

namespace App\Http\Controllers;

use App\Models\BookReview;
use Illuminate\Http\Request;
use Throwable;

class BookReviewController extends Controller
{
    public function index()
    {
        return view('reviews.index', [
            'title' => 'Moderasi Ulasan',
            'reviews' => BookReview::with(['book', 'member.user'])
                ->latest()
                ->get(),
        ]);
    }

    public function update(Request $request, BookReview $review)
    {
        $validated = $request->validate([
            'is_visible' => ['required', 'boolean'],
        ], [
            'is_visible.required' => 'Status visibilitas wajib diisi.',
            'is_visible.boolean' => 'Status visibilitas tidak valid.',
        ]);

        try {
            $review->update([
                'is_visible' => (bool) $validated['is_visible'],
            ]);

            $statusText = $review->is_visible ? 'ditampilkan' : 'disembunyikan';

            return redirect()->route('reviews.index')
                ->with('success', "Ulasan berhasil {$statusText}.");
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Terjadi kesalahan saat memperbarui status ulasan. Silakan coba lagi.');
        }
    }

    public function destroy(BookReview $review)
    {
        try {
            $review->delete();

            return redirect()->route('reviews.index')
                ->with('success', 'Ulasan berhasil dihapus.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Terjadi kesalahan saat menghapus ulasan. Silakan coba lagi.');
        }
    }
}
