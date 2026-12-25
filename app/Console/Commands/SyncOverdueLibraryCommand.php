<?php

namespace App\Console\Commands;

use App\Models\Borrowing;
use App\Services\ReservationService;
use Illuminate\Console\Command;

class SyncOverdueLibraryCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'library:sync-overdue';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sinkronisasi peminjaman yang melewati jatuh tempo (overdue) dan reservasi yang kedaluwarsa (expired) pada zona waktu Asia/Makassar';

    /**
     * Execute the console command.
     */
    public function handle(ReservationService $reservationService): int
    {
        $today = today('Asia/Makassar');

        $overdueCount = Borrowing::query()
            ->where('status', 'borrowed')
            ->whereDate('due_date', '<', $today)
            ->update(['status' => 'overdue']);

        $expiredCount = $reservationService->expireOverdueReservations();

        $this->info("Sinkronisasi selesai: {$overdueCount} peminjaman ditandai terlambat, {$expiredCount} reservasi kedaluwarsa.");

        return self::SUCCESS;
    }
}
