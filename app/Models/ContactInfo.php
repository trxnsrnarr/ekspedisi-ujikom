<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactInfo extends Model
{
    protected $table = 'contact_info';
    
    protected $fillable = [
        'address', 'phone', 'email', 'whatsapp', 'map_embed',
        'facebook', 'instagram', 'twitter', 'youtube', 'is_active'
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
    ];
    
    // Get active contact info
    public static function getActive()
    {
        return self::where('is_active', true)->first();
    }
}