<?php
// app/Models/Branch.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'name', 'city', 'address', 'phone', 'latitude', 'longitude', 'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relasi ke User
    public function users()
    {
        return $this->hasMany(User::class);
    }

    // Relasi ke Shipment (asal)
    public function shipmentsFrom()
    {
        return $this->hasMany(Shipment::class, 'origin_branch_id');
    }

    // Relasi ke Shipment (tujuan)
    public function shipmentsTo()
    {
        return $this->hasMany(Shipment::class, 'destination_branch_id');
    }

    // Relasi ke Vehicle
    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }

    // Relasi ke CourierRate
    public function courierRates()
    {
        return $this->hasMany(CourierRate::class);
    }
}