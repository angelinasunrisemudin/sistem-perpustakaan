<?php

namespace Database\Seeders;

use App\Models\BookReview;
use App\Models\Borrowing;
use Illuminate\Database\Seeder;

class BookReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sampleComments = [
            'Buku ini sangat bermanfaat dan mudah dipahami, penjelasannya runtut dari dasar hingga contoh nyata.',
            'Referensi yang bagus untuk belajar mandiri. Kondisi buku di perpustakaan juga masih sangat rapi.',
            'Isinya padat dan relevan dengan kebutuhan saat ini, sangat direkomendasikan untuk dibaca anggota lain.',
            'Pembahasannya cukup menarik, meskipun ada beberapa bagian teknis yang perlu dibaca ulang.',
            'Salah satu koleksi favorit saya di perpustakaan ini. Sangat membantu menyelesaikan tugas.',
        ];

        $borrowings = Borrowing::query()
            ->with('bookCopy')
            ->get();

        $seenPairs = [];
        $index = 0;

        foreach ($borrowings as $borrowing) {
            $bookId = $borrowing->bookCopy?->book_id;
            $memberId = $borrowing->member_id;

            if (! $bookId || ! $memberId) {
                continue;
            }

            $pairKey = "{$bookId}-{$memberId}";
            if (isset($seenPairs[$pairKey])) {
                continue;
            }
            $seenPairs[$pairKey] = true;

            BookReview::updateOrCreate(
                [
                    'book_id' => $bookId,
                    'member_id' => $memberId,
                ],
                [
                    'rating' => ($index % 2 === 0) ? 5 : 4,
                    'review' => $sampleComments[$index % count($sampleComments)],
                    'is_visible' => true,
                ]
            );

            $index++;
        }
    }
}
