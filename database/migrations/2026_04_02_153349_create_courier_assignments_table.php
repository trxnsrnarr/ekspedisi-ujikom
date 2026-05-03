<?php
// database/migrations/2024_01_01_000015_create_courier_assignments_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courier_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('courier_id')->constrained('users');
            $table->foreignId('shipment_id')->constrained('shipments');
            $table->date('assignment_date');
            $table->date('completed_date')->nullable();
            $table->enum('status', ['assigned', 'in_progress', 'completed', 'cancelled'])->default('assigned');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courier_assignments');
    }
};