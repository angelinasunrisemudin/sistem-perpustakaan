<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\BookCopy;
use Illuminate\Database\Seeder;

class BookCopySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = Book::orderBy('id')->get();
        $year = (int) date('Y');
        $sequence = 1;

        foreach ($books as $index => $book) {
            $copyCount = 2 + ($index % 4); // 2 to 5 copies per book

            for ($i = 0; $i < $copyCount; $i++) {
                $code = sprintf('INV-%d-%04d', $year, $sequence);
                $sequence++;

                $condition = 'good';
                $status = 'available';

                if ($i === $copyCount - 1 && $index % 3 === 0) {
                    $status = 'borrowed';
                } elseif ($i === $copyCount - 1 && $index % 4 === 1) {
                    $condition = 'fair';
                    $status = 'maintenance';
                } elseif ($i === 1 && $index % 5 === 0) {
                    $condition = 'fair';
                }

                BookCopy::updateOrCreate(
                    ['inventory_code' => $code],
                    [
                        'book_id' => $book->id,
                        'condition' => $condition,
                        'status' => $status,
                        'acquired_date' => now()->subDays(10 + ($sequence * 3))->toDateString(),
                        'notes' => $status === 'maintenance' ? 'Perlu perbaikan jilid ringan.' : null,
                    ]
                );
            }
        }
    }
}
