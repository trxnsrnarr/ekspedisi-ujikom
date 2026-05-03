<?php
// app/Models/Vehicle.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'plate_number', 'type', 'brand', 'model', 'year', 'max_capacity_kg', 'courier_id', 'branch_id', 'is_active'
    ];

    protected $casts = [
        'max_capacity_kg' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function courier()
    {
        return $this->belongsTo(User::class, 'courier_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function shipments()
    {
        return $this->hasMany(Shipment::class);
    }
}