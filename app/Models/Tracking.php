<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tracking extends Model
{
    use HasFactory;

    // Gunakan nama tabel yang benar
    protected $table = 'shipment_trackings';

    protected $fillable = [
        'shipment_id',
        'status',
        'description',
        'location',
        'photo',
        'tracked_at'
    ];

    protected $casts = [
        'tracked_at' => 'datetime'
    ];

    // Relasi ke Shipment
    public function shipment()
    {
        return $this->belongsTo(Shipment::class);
    }
}