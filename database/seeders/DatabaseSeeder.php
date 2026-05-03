<?php
// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Branches
        DB::table('branches')->insert([
            ['name' => 'Cabang Pusat Jakarta', 'city' => 'Jakarta', 'address' => 'Jl. Sudirman No. 1', 'phone' => '021-1234567', 'is_active' => true],
            ['name' => 'Cabang Surabaya', 'city' => 'Surabaya', 'address' => 'Jl. Raya Darmo No. 89', 'phone' => '031-7654321', 'is_active' => true],
            ['name' => 'Cabang Bandung', 'city' => 'Bandung', 'address' => 'Jl. Asia Afrika No. 45', 'phone' => '022-9876543', 'is_active' => true],
            ['name' => 'Cabang Medan', 'city' => 'Medan', 'address' => 'Jl. Gatot Subroto No. 23', 'phone' => '061-4567890', 'is_active' => true],
            ['name' => 'Cabang Makassar', 'city' => 'Makassar', 'address' => 'Jl. Urip Sumoharjo No. 67', 'phone' => '0411-3456789', 'is_active' => true],
        ]);
        
        // 2. Admin User
        DB::table('users')->insert([
            'name' => 'Administrator',
            'email' => 'admin@ekspedisi.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'branch_id' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        // 3. Customers
        DB::table('customers')->insert([
            'name' => 'Budi Santoso',
            'email' => 'budi@email.com',
            'password' => Hash::make('password'),
            'address' => 'Jl. Merdeka No. 10',
            'city' => 'Jakarta',
            'phone' => '081234567890',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        // 4. Rates
        $cities = ['Jakarta', 'Surabaya', 'Bandung', 'Medan', 'Makassar'];
        foreach ($cities as $origin) {
            foreach ($cities as $destination) {
                if ($origin != $destination) {
                    DB::table('rates')->insert([
                        'origin_city' => $origin,
                        'destination_city' => $destination,
                        'price_per_kg' => rand(8000, 25000),
                        'estimated_days' => rand(1, 5),
                        'service_type' => 'reguler',
                        'is_active' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }
}