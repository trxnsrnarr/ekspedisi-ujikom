<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('shipments', function (Blueprint $table) {
            // Cek dan tambah kolom yang belum ada
            if (!Schema::hasColumn('shipments', 'origin_city_id')) {
                $table->string('origin_city_id')->nullable();
            }
            if (!Schema::hasColumn('shipments', 'destination_city_id')) {
                $table->string('destination_city_id')->nullable();
            }
            if (!Schema::hasColumn('shipments', 'midtrans_token')) {
                $table->string('midtrans_token')->nullable();
            }
            if (!Schema::hasColumn('shipments', 'midtrans_transaction_id')) {
                $table->string('midtrans_transaction_id')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropColumn(['origin_city_id', 'destination_city_id', 'midtrans_token', 'midtrans_transaction_id']);
        });
    }
};