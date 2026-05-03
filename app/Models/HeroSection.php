<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSection extends Model
{
    protected $table = 'hero_sections';
    
    protected $fillable = [
        'title', 'subtitle', 'description', 'background_image',
        'button_primary_text', 'button_primary_link',
        'button_secondary_text', 'button_secondary_link',
        'right_side_image', 'is_active'
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
    ];
    
    // Get active hero section
    public static function getActive()
    {
        return self::where('is_active', true)->first();
    }
}