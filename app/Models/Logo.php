<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Logo extends Model
{
    protected $table = 'logos'; // Pastikan nama tabel sesuai
    protected $fillable = ['name', 'path', 'is_active'];
    
    protected $casts = [
        'is_active' => 'boolean',
    ];
    
    // Helper get logo by name
    public static function getLogo($name)
    {
        $logo = self::where('name', $name)->where('is_active', true)->first();
        return $logo ? $logo->path : null;
    }
    
    // =============================================
    // TAMBAHKAN METHOD INI
    // =============================================
    public static function setLogo($name, $path)
    {
        // Cari logo berdasarkan nama, jika ada update path, jika tidak buat baru
        $logo = self::where('name', $name)->first();
        
        if ($logo) {
            $logo->path = $path;
            $logo->is_active = true;
            $logo->save();
        } else {
            $logo = self::create([
                'name' => $name,
                'path' => $path,
                'is_active' => true,
            ]);
        }
        
        return $logo;
    }
    
    // Optional: method untuk menonaktifkan logo
    public static function deactivateLogo($name)
    {
        $logo = self::where('name', $name)->first();
        if ($logo) {
            $logo->is_active = false;
            $logo->save();
        }
        return $logo;
    }
}