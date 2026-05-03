<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Hapus foreign key constraints
        Schema::table('cities', function (Blueprint $table) {
            $table->dropForeign(['province_id']);
        });
        
        // Ubah kolom id menjadi auto increment
        Schema::table('provinces', function (Blueprint $table) {
            $table->bigIncrements('id')->change();
        });
        
        // Tambahkan kembali foreign key
        Schema::table('cities', function (Blueprint $table) {
            $table->foreign('province_id')->references('id')->on('provinces')->onDelete('cascade');
        });
    }
    
    public function down()
    {
        Schema::table('cities', function (Blueprint $table) {
            $table->dropForeign(['province_id']);
        });
        
        Schema::table('provinces', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->change();
        });
        
        Schema::table('cities', function (Blueprint $table) {
            $table->foreign('province_id')->references('id')->on('provinces');
        });
    }
};