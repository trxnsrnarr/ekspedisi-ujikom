<?php
// app/Console/Commands/CheckExpiredPayments.php

namespace App\Console\Commands;

use App\Models\Shipment;
use App\Models\Tracking;
use Illuminate\Console\Command;

class CheckExpiredPayments extends Command
{
    protected $signature = 'payments:check-expired';
    protected $description = 'Check and cancel expired unpaid payments';

    public function handle()
    {
        // Cari shipment yang expired (unpaid, pending, dan payment_expired_at < now)
        $expiredShipments = Shipment::where('payment_status', 'unpaid')
            ->where('status', 'pending')
            ->where('payment_expired_at', '<', now())
            ->get();
        
        $count = 0;
        
        foreach ($expiredShipments as $shipment) {
            // UPDATE status jadi cancelled (BUKAN DELETE!)
            $shipment->status = 'cancelled';
            $shipment->payment_status = 'expired';
            $shipment->save();
            
            // Buat tracking record
            Tracking::create([
                'shipment_id' => $shipment->id,
                'status' => 'cancelled',
                'description' => 'Pesanan dibatalkan otomatis karena melewati batas waktu pembayaran (2 jam)',
                'location' => 'System',
                'tracked_at' => now()
            ]);
            
            $count++;
            $this->info("Shipment {$shipment->tracking_number} has been cancelled due to expired payment");
        }
        
        $this->info("Total {$count} expired shipments have been cancelled.");
    }
}