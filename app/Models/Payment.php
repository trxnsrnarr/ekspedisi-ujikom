<?php
// app/Models/Payment.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'shipment_id', 'amount', 'payment_method', 'payment_status',
        'payment_date', 'payment_proof', 'transaction_id', 'notes'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'date',
    ];

    public function shipment()
    {
        return $this->belongsTo(Shipment::class);
    }

    public function markAsPaid()
    {
        $this->payment_status = 'paid';
        $this->payment_date = now();
        $this->save();
        
        return true;
    }
}