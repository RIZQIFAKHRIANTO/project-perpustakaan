<?php

namespace App\Console\Commands;

use App\Models\Reservation;
use Illuminate\Console\Command;

class CleanupExpiredReservations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reservations:cleanup-expired {--dry-run : Show what would be cleaned up without actually doing it}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up expired reservations by marking them as expired';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting cleanup of expired reservations...');

        // Find all active reservations that have expired
        $expiredReservations = Reservation::active()
            ->where('expiration_date', '<', now())
            ->with(['user', 'buku'])
            ->get();

        if ($expiredReservations->isEmpty()) {
            $this->info('No expired reservations found.');
            return;
        }

        $this->info("Found {$expiredReservations->count()} expired reservations:");

        foreach ($expiredReservations as $reservation) {
            $this->line("- {$reservation->user->nama_lengkap} - {$reservation->buku->judul} (Expired: {$reservation->expiration_date->format('Y-m-d')})");
        }

        if ($this->option('dry-run')) {
            $this->warn('Dry run mode: No changes were made.');
            return;
        }

        if (!$this->confirm('Do you want to mark these reservations as expired?')) {
            $this->info('Operation cancelled.');
            return;
        }

        $updatedCount = 0;
        foreach ($expiredReservations as $reservation) {
            if ($reservation->markAsExpired()) {
                $updatedCount++;
            }
        }

        $this->info("Successfully marked {$updatedCount} reservations as expired.");
    }
}
