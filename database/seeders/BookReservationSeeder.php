<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\BookCopy;
use App\Models\BookReservation;
use App\Models\Member;
use Illuminate\Database\Seeder;

class BookReservationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $activeMembers = Member::query()->where('status', 'active')->orderBy('id')->get();
        $books = Book::query()->orderBy('id')->get();

        if ($activeMembers->isEmpty() || $books->count() < 4) {
            return;
        }

        $now = now('Asia/Makassar');
        $availableCopies = BookCopy::query()->where('status', 'available')->orderBy('id')->get();

        $readyCopy = $availableCopies->firstWhere('book_id', $books[1]->id);

        $records = [
            [
                'reservation_code' => 'RSV-' . $now->format('Ymd') . '-0001',
                'member_id' => $activeMembers[0]->id,
                'book_id' => $books[0]->id,
                'book_copy_id' => null,
                'reserved_at' => $now->copy()->subHours(6),
                'expires_at' => null,
                'status' => 'pending',
                'notes' => 'Menunggu ketersediaan eksemplar buku.',
            ],
            [
                'reservation_code' => 'RSV-' . $now->format('Ymd') . '-0002',
                'member_id' => $activeMembers[1 % $activeMembers->count()]->id,
                'book_id' => $books[1]->id,
                'book_copy_id' => $readyCopy?->id,
                'reserved_at' => $now->copy()->subHours(12),
                'expires_at' => $now->copy()->addHours(36),
                'status' => $readyCopy ? 'ready' : 'pending',
                'notes' => $readyCopy ? 'Buku sudah disiapkan di meja sirkulasi.' : 'Menunggu eksemplar tersedia.',
            ],
            [
                'reservation_code' => 'RSV-' . $now->copy()->subDays(10)->format('Ymd') . '-0003',
                'member_id' => $activeMembers[2 % $activeMembers->count()]->id,
                'book_id' => $books[2]->id,
                'book_copy_id' => null,
                'reserved_at' => $now->copy()->subDays(10),
                'expires_at' => $now->copy()->subDays(8),
                'status' => 'fulfilled',
                'notes' => 'Reservasi telah diambil dan dipinjam.',
            ],
            [
                'reservation_code' => 'RSV-' . $now->copy()->subDays(20)->format('Ymd') . '-0004',
                'member_id' => $activeMembers[3 % $activeMembers->count()]->id,
                'book_id' => $books[3]->id,
                'book_copy_id' => null,
                'reserved_at' => $now->copy()->subDays(20),
                'expires_at' => $now->copy()->subDays(18),
                'status' => 'cancelled',
                'notes' => 'Dibatalkan oleh anggota karena berhalangan hadir.',
            ],
        ];

        foreach ($records as $record) {
            $reservation = BookReservation::updateOrCreate(
                ['reservation_code' => $record['reservation_code']],
                $record
            );

            if ($reservation->status === 'ready' && $reservation->bookCopy) {
                $reservation->bookCopy->update(['status' => 'reserved']);
            }
        }
    }
}
