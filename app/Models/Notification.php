<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table = 'notifications';
    
    protected $fillable = [
        'user_id',
        'customer_id',
        'title',
        'message',
        'type',
        'is_read',
        'link'
    ];
    
    protected $casts = [
        'is_read' => 'boolean'
    ];
}