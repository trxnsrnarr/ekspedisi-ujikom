<?php
// app/Models/Shipment.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'tracking_number', 'sender_id', 'receiver_id', 'origin_branch_id',
        'destination_branch_id', 'courier_id', 'vehicle_id', 'rate_id',
        'total_weight', 'total_price', 'status', 'shipment_date',
        'estimated_delivery_date', 'actual_delivery_date', 'photo', 'notes',
        'is_insured', 'insurance_amount'
    ];

    protected $casts = [
        'shipment_date' => 'date',
        'estimated_delivery_date' => 'date',
        'actual_delivery_date' => 'date',
        'total_weight' => 'decimal:2',
        'total_price' => 'decimal:2',
        'is_insured' => 'boolean'
    ];

    // Generate tracking number otomatis
    public static function generateTrackingNumber()
    {
        $prefix = 'EXP';
        $year = date('Y');
        $month = date('m');
        $lastShipment = self::whereYear('created_at', $year)
                            ->whereMonth('created_at', $month)
                            ->orderBy('id', 'desc')
                            ->first();
        
        if ($lastShipment) {
            $lastNumber = (int)substr($lastShipment->tracking_number, -6);
            $newNumber = str_pad($lastNumber + 1, 6, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '000001';
        }
        
        return $prefix . $year . $month . $newNumber;
    }

    public function sender()
    {
        return $this->belongsTo(Customer::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(Customer::class, 'receiver_id');
    }

    public function originBranch()
    {
        return $this->belongsTo(Branch::class, 'origin_branch_id');
    }

    public function destinationBranch()
    {
        return $this->belongsTo(Branch::class, 'destination_branch_id');
    }

    public function courier()
    {
        return $this->belongsTo(User::class, 'courier_id');
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function rate()
    {
        return $this->belongsTo(Rate::class);
    }

    public function items()
    {
        return $this->hasMany(ShipmentItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function trackings()
    {
        return $this->hasMany(ShipmentTracking::class)->orderBy('tracked_at', 'desc');
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }

    // Helper method untuk update status
    public function updateStatus($newStatus, $location = null, $description = null)
    {
        $this->status = $newStatus;
        
        if ($newStatus == 'delivered') {
            $this->actual_delivery_date = now();
        }
        
        $this->save();
        
        // Tambah tracking
        $this->trackings()->create([
            'location' => $location ?? $this->originBranch->city,
            'description' => $description ?? $this->getStatusDescription($newStatus),
            'status' => $this->getTrackingStatus($newStatus),
            'tracked_at' => now()
        ]);
        
        return true;
    }
    
    private function getStatusDescription($status)
    {
        $descriptions = [
            'picked_up' => 'Paket telah diambil oleh kurir',
            'in_transit' => 'Paket sedang dalam perjalanan',
            'arrived_at_branch' => 'Paket telah tiba di cabang tujuan',
            'out_for_delivery' => 'Paket sedang dalam pengiriman ke alamat tujuan',
            'delivered' => 'Paket telah diterima oleh penerima',
            'cancelled' => 'Pengiriman dibatalkan'
        ];
        
        return $descriptions[$status] ?? 'Status diperbarui';
    }
    
    private function getTrackingStatus($status)
    {
        $mapping = [
            'picked_up' => 'picked_up',
            'in_transit' => 'in_transit',
            'arrived_at_branch' => 'arrived_at_branch',
            'out_for_delivery' => 'out_for_delivery',
            'delivered' => 'delivered'
        ];
        
        return $mapping[$status] ?? 'in_transit';
    }

    // Di dalam class Shipment (app/Models/Shipment.php)

public function pickupCourier()
{
    return $this->belongsTo(User::class, 'pickup_by_courier_id');
}

// Relasi ke province pengirim
public function senderProvince()
{
    return $this->belongsTo(Province::class, 'sender_province_id');
}

// Relasi ke city pengirim
public function senderCity()
{
    return $this->belongsTo(City::class, 'sender_city_id');
}

// Relasi ke province penerima
public function receiverProvince()
{
    return $this->belongsTo(Province::class, 'receiver_province_id');
}

// Relasi ke city penerima
public function receiverCity()
{
    return $this->belongsTo(City::class, 'receiver_city_id');
}

}