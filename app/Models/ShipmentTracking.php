<?php
// app/Models/ShipmentTracking.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShipmentTracking extends Model
{
    use HasFactory;

    protected $fillable = [
        'shipment_id', 
        'location', 
        'description', 
        'status', 
        'branch_id', 
        'courier_id', 
        'tracked_at',
        'photo'  // <-- TAMBAHKAN INI!
    ];

    protected $casts = [
        'tracked_at' => 'datetime',
    ];

    public function shipment()
    {
        return $this->belongsTo(Shipment::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function courier()
    {
        return $this->belongsTo(User::class, 'courier_id');
    }
}