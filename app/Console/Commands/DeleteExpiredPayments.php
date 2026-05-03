<?php

namespace App\Console\Commands;

use App\Models\Shipment;
use Illuminate\Console\Command;

class DeleteExpiredPayments extends Command
{
    protected $signature = 'payments:delete-expired';
    protected $description = 'Delete expired unpaid shipments';

    public function handle()
    {
        // Hanya hapus yang expired lebih dari 1 jam yang lalu (buffer)
        $expired = Shipment::where('payment_status', 'unpaid')
                           ->where('payment_expired_at', '<', now()->subMinutes(30))
                           ->delete();
        
        $this->info("Deleted {$expired} expired shipments");
        
        // Tampilkan sisa pesanan yang unpaid
        $remaining = Shipment::where('payment_status', 'unpaid')->count();
        $this->info("Remaining unpaid shipments: {$remaining}");
    }
}