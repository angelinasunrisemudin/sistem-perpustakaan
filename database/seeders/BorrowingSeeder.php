<?php

namespace Database\Seeders;

use App\Models\BookCopy;
use App\Models\BookReservation;
use App\Models\Borrowing;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Seeder;

class BorrowingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::query()->where('role', 'Admin')->first() ?? User::first();
        $members = Member::query()->orderBy('id')->get();
        $copies = BookCopy::query()->whereIn('status', ['available', 'borrowed'])->orderBy('id')->get();

        if (! $admin || $members->isEmpty() || $copies->count() < 6) {
            return;
        }

        $now = now('Asia/Makassar');
        $fulfilledReservation = BookReservation::query()->where('status', 'fulfilled')->first();

        $scenarios = [
            // Active borrowing (borrowed)
            [
                'borrowing_code' => 'BRW-' . $now->format('Ymd') . '-0001',
                'member_id' => $members[0]->id,
                'book_copy_id' => $copies[0]->id,
                'processed_by' => $admin->id,
                'reservation_id' => null,
                'borrowed_at' => $now->copy()->subDays(2),
                'due_date' => $now->copy()->addDays(5)->toDateString(),
                'returned_at' => null,
                'extended_count' => 0,
                'return_condition' => null,
                'status' => 'borrowed',
                'notes' => 'Peminjaman reguler 7 hari.',
                'copy_status' => 'borrowed',
            ],
            // Overdue borrowing
            [
                'borrowing_code' => 'BRW-' . $now->copy()->subDays(12)->format('Ymd') . '-0002',
                'member_id' => $members[1 % $members->count()]->id,
                'book_copy_id' => $copies[1]->id,
                'processed_by' => $admin->id,
                'reservation_id' => null,
                'borrowed_at' => $now->copy()->subDays(12),
                'due_date' => $now->copy()->subDays(5)->toDateString(),
                'returned_at' => null,
                'extended_count' => 0,
                'return_condition' => null,
                'status' => 'overdue',
                'notes' => 'Melewati jatuh tempo, perlu pengingat pengembalian.',
                'copy_status' => 'borrowed',
            ],
            // Returned late (generates unpaid/paid fine in FineSeeder)
            [
                'borrowing_code' => 'BRW-' . $now->copy()->subDays(25)->format('Ymd') . '-0003',
                'member_id' => $members[2 % $members->count()]->id,
                'book_copy_id' => $copies[2]->id,
                'processed_by' => $admin->id,
                'reservation_id' => $fulfilledReservation?->id,
                'borrowed_at' => $now->copy()->subDays(25),
                'due_date' => $now->copy()->subDays(18)->toDateString(),
                'returned_at' => $now->copy()->subDays(15),
                'extended_count' => 0,
                'return_condition' => 'good',
                'status' => 'returned',
                'notes' => 'Dikembalikan terlambat 3 hari dalam kondisi baik.',
                'copy_status' => 'available',
            ],
            // Returned on time (1 month ago)
            [
                'borrowing_code' => 'BRW-' . $now->copy()->subMonths(1)->format('Ymd') . '-0004',
                'member_id' => $members[3 % $members->count()]->id,
                'book_copy_id' => $copies[3]->id,
                'processed_by' => $admin->id,
                'reservation_id' => null,
                'borrowed_at' => $now->copy()->subMonths(1)->subDays(7),
                'due_date' => $now->copy()->subMonths(1)->toDateString(),
                'returned_at' => $now->copy()->subMonths(1)->subDays(1),
                'extended_count' => 1,
                'return_condition' => 'good',
                'status' => 'returned',
                'notes' => 'Diperpanjang 1 kali dan dikembalikan tepat waktu.',
                'copy_status' => 'available',
            ],
            // Returned damaged (2 months ago)
            [
                'borrowing_code' => 'BRW-' . $now->copy()->subMonths(2)->format('Ymd') . '-0005',
                'member_id' => $members[0]->id,
                'book_copy_id' => $copies[4]->id,
                'processed_by' => $admin->id,
                'reservation_id' => null,
                'borrowed_at' => $now->copy()->subMonths(2)->subDays(10),
                'due_date' => $now->copy()->subMonths(2)->subDays(3),
                'returned_at' => $now->copy()->subMonths(2)->subDays(3),
                'extended_count' => 0,
                'return_condition' => 'fair',
                'status' => 'returned',
                'notes' => 'Sampul sedikit terlipat namun masih layak baca.',
                'copy_status' => 'available',
            ],
            // Returned 3 months ago (for monthly trend chart)
            [
                'borrowing_code' => 'BRW-' . $now->copy()->subMonths(3)->format('Ymd') . '-0006',
                'member_id' => $members[1 % $members->count()]->id,
                'book_copy_id' => $copies[5]->id,
                'processed_by' => $admin->id,
                'reservation_id' => null,
                'borrowed_at' => $now->copy()->subMonths(3)->subDays(8),
                'due_date' => $now->copy()->subMonths(3)->subDays(1),
                'returned_at' => $now->copy()->subMonths(3),
                'extended_count' => 0,
                'return_condition' => 'good',
                'status' => 'returned',
                'notes' => 'Dikembalikan terlambat 1 hari.',
                'copy_status' => 'available',
            ],
        ];

        foreach ($scenarios as $scenario) {
            $copyStatus = $scenario['copy_status'];
            unset($scenario['copy_status']);

            $borrowing = Borrowing::updateOrCreate(
                ['borrowing_code' => $scenario['borrowing_code']],
                $scenario
            );

            $borrowing->bookCopy?->update(['status' => $copyStatus]);
        }
    }
}
