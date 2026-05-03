<?php
// app/Models/District.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    use HasFactory;

    protected $table = 'districts';
    
    protected $fillable = [
        'id', 'city_id', 'name', 'postal_code'
    ];

    public $incrementing = false;
    public $timestamps = true;

    // Relasi ke City
    public function city()
    {
        return $this->belongsTo(City::class, 'city_id', 'id');
    }

    // Relasi ke CourierRate
    public function courierRates()
    {
        return $this->hasMany(CourierRate::class, 'district_id', 'id');
    }
}