<?php
// app/Models/City.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    use HasFactory;

    protected $table = 'cities';
    
    protected $fillable = [
        'id', 'province_id', 'name', 'type', 'postal_code'
    ];

    public $incrementing = false;
    public $timestamps = true;

    // Relasi ke Province
    public function province()
    {
        return $this->belongsTo(Province::class, 'province_id', 'id');
    }

    // Relasi ke District
    public function districts()
    {
        return $this->hasMany(District::class, 'city_id', 'id');
    }
}