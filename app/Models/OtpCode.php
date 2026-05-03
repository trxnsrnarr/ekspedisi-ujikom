<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OtpCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'phone', 'code', 'expires_at'
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    // Cek apakah OTP masih valid
    public function isValid()
    {
        return $this->expires_at > now();
    }

    // Generate OTP random
    public static function generateCode()
    {
        return rand(100000, 999999);
    }
}