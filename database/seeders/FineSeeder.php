<?php

namespace Database\Seeders;

use App\Models\Borrowing;
use App\Models\Fine;
use App\Models\User;
use Illuminate\Database\Seeder;

class FineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::query()->where('role', 'Admin')->first() ?? User::first();
        $borrowings = Borrowing::query()->orderBy('id')->get();

        if (! $admin || $borrowings->count() < 3) {
            return;
        }

        $now = now('Asia/Makassar');

        $lateReturned = $borrowings->firstWhere('status', 'returned');
        $overdueBorrowing = $borrowings->firstWhere('status', 'overdue');
        $olderBorrowing = $borrowings->last();

        $records = [];

        if ($overdueBorrowing) {
            $records[] = [
                'borrowing_id' => $overdueBorrowing->id,
                'member_id' => $overdueBorrowing->member_id,
                'paid_by' => null,
                'fine_type' => 'late',
                'late_days' => 5,
                'daily_rate' => 1000,
                'amount' => 5000,
                'status' => 'unpaid',
                'paid_at' => null,
                'notes' => 'Denda keterlambatan berjalan 5 hari.',
            ];
        }

        if ($lateReturned) {
            $records[] = [
                'borrowing_id' => $lateReturned->id,
                'member_id' => $lateReturned->member_id,
                'paid_by' => $admin->id,
                'fine_type' => 'late',
                'late_days' => 3,
                'daily_rate' => 1000,
                'amount' => 3000,
                'status' => 'paid',
                'paid_at' => $now->copy()->subDays(14),
                'notes' => 'Dibayar tunai di meja sirkulasi.',
            ];
        }

        if ($olderBorrowing && $olderBorrowing->id !== $lateReturned?->id) {
            $records[] = [
                'borrowing_id' => $olderBorrowing->id,
                'member_id' => $olderBorrowing->member_id,
                'paid_by' => $admin->id,
                'fine_type' => 'late',
                'late_days' => 1,
                'daily_rate' => 1000,
                'amount' => 1000,
                'status' => 'waived',
                'paid_at' => $now->copy()->subMonths(3),
                'notes' => 'Dibebaskan karena keterlambatan 1 hari saat libur nasional.',
            ];
        }

        foreach ($records as $record) {
            Fine::updateOrCreate(
                [
                    'borrowing_id' => $record['borrowing_id'],
                    'fine_type' => $record['fine_type'],
                ],
                $record
            );
        }
    }
}
