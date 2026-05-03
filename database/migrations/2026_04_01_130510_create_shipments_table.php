<?php
// database/migrations/2024_01_01_000006_create_shipments_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_number')->unique();
            $table->foreignId('sender_id')->constrained('customers');
            $table->foreignId('receiver_id')->constrained('customers');
            $table->foreignId('origin_branch_id')->constrained('branches');
            $table->foreignId('destination_branch_id')->constrained('branches');
            $table->foreignId('courier_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('vehicle_id')->nullable()->constrained('vehicles')->onDelete('set null');
            $table->foreignId('rate_id')->constrained('rates');
            $table->decimal('total_weight', 10, 2);
            $table->decimal('total_price', 15, 2);
            $table->enum('status', ['pending', 'picked_up', 'in_transit', 'arrived_at_branch', 'out_for_delivery', 'delivered', 'cancelled'])->default('pending');
            $table->date('shipment_date');
            $table->date('estimated_delivery_date')->nullable();
            $table->date('actual_delivery_date')->nullable();
            $table->string('photo', 255)->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_insured')->default(false);
            $table->decimal('insurance_amount', 15, 2)->default(0);
            $table->timestamps();
            
            $table->index('tracking_number');
            $table->index('status');
            $table->index('shipment_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};