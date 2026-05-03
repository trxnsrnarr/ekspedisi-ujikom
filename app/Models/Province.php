<?php
// app/Models/Province.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    use HasFactory;

    protected $table = 'provinces';
    
    protected $fillable = [
        'id', 'name', 'code', 'island'
    ];

    public $incrementing = false;
    public $timestamps = true;

    // Relasi ke City
    public function cities()
    {
        return $this->hasMany(City::class, 'province_id', 'id');
    }
}