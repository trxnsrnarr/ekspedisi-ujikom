<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutUs extends Model
{
    protected $table = 'about_us';
    
    protected $fillable = [
        'title',
        'description',
        'vision',
        'mission',
        'image',
        'is_active'
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
    ];
    
    // =============================================
    // TAMBAHKAN METHOD INI
    // =============================================
    public static function getActive()
    {
        return self::where('is_active', 1)->first();
    }
}