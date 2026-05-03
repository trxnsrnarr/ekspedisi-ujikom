<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question'); // Pertanyaan
            $table->text('answer'); // Jawaban
            $table->string('category', 50); // Kategori: pengiriman, pembayaran, tracking, akun
            $table->integer('sort_order')->default(0); // Urutan tampilan
            $table->boolean('is_active')->default(true); // Aktif atau tidak
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('faqs');
    }
};