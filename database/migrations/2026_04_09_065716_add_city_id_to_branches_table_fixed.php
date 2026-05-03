<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('branches', function (Blueprint $table) {
            if (!Schema::hasColumn('branches', 'city_id')) {
                // Hanya tambah kolom, tanpa foreign key dulu
                $table->unsignedBigInteger('city_id')->nullable()->after('city');
            }
        });
    }

    public function down()
    {
        Schema::table('branches', function (Blueprint $table) {
            $table->dropColumn('city_id');
        });
    }
};