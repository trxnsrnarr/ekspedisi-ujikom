<?php
// database/migrations/2024_01_01_000002_create_branches_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            $table->string('code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('branches');
    }
};