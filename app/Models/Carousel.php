<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carousel extends Model
{
    protected $fillable = [
        'title', 'subtitle', 'description', 'image', 
        'button_text', 'button_link', 'bg_color', 
        'sort_order', 'is_active'
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
    
    // Scope untuk yang aktif
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    
    // Scope untuk yang diurutkan
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc');
    }
}