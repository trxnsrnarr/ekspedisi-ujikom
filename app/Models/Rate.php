<?php
// app/Models/Rate.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rate extends Model
{
    use HasFactory;

    protected $fillable = [
        'origin_city', 'destination_city', 'price_per_kg', 'estimated_days',
        'service_type', 'min_weight', 'max_weight', 'is_active'
    ];

    protected $casts = [
        'price_per_kg' => 'decimal:2',
        'min_weight' => 'decimal:2',
        'max_weight' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function shipments()
    {
        return $this->hasMany(Shipment::class);
    }

    public function calculatePrice($weight)
    {
        $weight = max($weight, $this->min_weight);
        if ($this->max_weight && $weight > $this->max_weight) {
            $weight = $this->max_weight;
        }
        
        return $weight * $this->price_per_kg;
    }

    // Relasi ke kota asal
    public function originCity()
    {
        return $this->belongsTo(City::class, 'origin_city', 'name');
    }

    // Relasi ke kota tujuan
    public function destinationCity()
    {
        return $this->belongsTo(City::class, 'destination_city', 'name');
    }
}