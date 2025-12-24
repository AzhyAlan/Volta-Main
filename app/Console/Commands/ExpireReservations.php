<?php

namespace App\Console\Commands;

use App\Models\Reservation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class ExpireReservations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reservations:expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mark expired reservations as completed and free their PCs';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = now();
        
        // Find all approved reservations that have ended
        $expiredReservations = Reservation::where('status', 'approved')
            ->where('end_time', '<=', $now)
            ->get();
        
        $count = 0;
        foreach ($expiredReservations as $reservation) {
            $reservation->update(['status' => 'completed']);
            $reservation->pc->update(['status' => 'free']);
            $count++;
        }
        
        if ($count > 0) {
            // Update cache timestamp for real-time updates
            Cache::put('pcs_last_update', time(), 86400);
            $this->info("Expired {$count} reservation(s) and freed their PCs.");
        } else {
            $this->info('No expired reservations found.');
        }
        
        return Command::SUCCESS;
    }
}
