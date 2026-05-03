<?php
// app/Models/CourierRate.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourierRate extends Model
{
    use HasFactory;

    protected $table = 'courier_rates';
    
    protected $fillable = [
        'branch_id', 'district_id', 'price', 'estimated_days', 'is_active'
    ];

    // Relasi ke Branch
    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id');
    }

    // Relasi ke District
    public function district()
    {
        return $this->belongsTo(District::class, 'district_id', 'id');
    }
}