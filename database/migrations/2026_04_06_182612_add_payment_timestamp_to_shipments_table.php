<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('shipments', function (Blueprint $table) {
            if (!Schema::hasColumn('shipments', 'payment_token')) {
                $table->string('payment_token')->nullable()->after('payment_proof');
            }
            if (!Schema::hasColumn('shipments', 'paid_at')) {
                $table->timestamp('paid_at')->nullable()->after('payment_token');
            }
            if (!Schema::hasColumn('shipments', 'payment_expired_at')) {
                $table->timestamp('payment_expired_at')->nullable()->after('paid_at');
            }
        });
    }

    public function down()
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropColumn(['payment_token', 'paid_at', 'payment_expired_at']);
        });
    }
};