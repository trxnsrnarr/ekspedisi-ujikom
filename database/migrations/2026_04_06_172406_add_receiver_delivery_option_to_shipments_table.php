<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->enum('receiver_delivery_option', ['delivery', 'pickup_branch'])
                  ->default('delivery')
                  ->after('delivery_type')
                  ->comment('delivery: diantar ke rumah, pickup_branch: ambil di cabang');
            $table->bigInteger('pickup_branch_id')->nullable()->after('receiver_delivery_option');
        });
    }

    public function down()
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropColumn(['receiver_delivery_option', 'pickup_branch_id']);
        });
    }
};