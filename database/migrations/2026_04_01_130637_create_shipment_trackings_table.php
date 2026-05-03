<?php
// database/migrations/2024_01_01_000009_create_shipment_trackings_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipment_trackings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_id')->constrained('shipments')->onDelete('cascade');
            $table->string('location');
            $table->text('description')->nullable();
            $table->enum('status', ['picked_up', 'in_transit', 'arrived_at_branch', 'out_for_delivery', 'delivered']);
            $table->foreignId('branch_id')->nullable()->constrained('branches')->onDelete('set null');
            $table->foreignId('courier_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('tracked_at')->useCurrent();
            $table->timestamps();
            
            $table->index('shipment_id');
            $table->index('tracked_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipment_trackings');
    }
};