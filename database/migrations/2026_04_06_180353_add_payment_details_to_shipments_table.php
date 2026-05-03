<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('shipments', function (Blueprint $table) {
            // Tambahkan kolom yang belum ada
            $table->string('payment_token')->nullable()->after('payment_proof');
            $table->timestamp('paid_at')->nullable()->after('payment_token');
            $table->timestamp('payment_expired_at')->nullable()->after('paid_at');
            $table->string('virtual_account')->nullable()->after('payment_expired_at');
            
            // Ubah default payment_status jadi 'unpaid' (bukan 'pending')
            // Karena 'pending' membingungkan dengan status pengiriman
            $table->string('payment_status')->default('unpaid')->change();
        });
    }

    public function down()
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropColumn(['payment_token', 'paid_at', 'payment_expired_at', 'virtual_account']);
            $table->string('payment_status')->default('pending')->change();
        });
    }
};