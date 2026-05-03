<?php

// 5. Migration untuk Hero Section
// database/migrations/2026_05_02_000005_create_hero_sections_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHeroSectionsTable extends Migration
{
    public function up()
    {
        Schema::create('hero_sections', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->text('description');
            $table->string('background_image')->nullable();
            $table->string('button_primary_text')->default('Kirim Sekarang');
            $table->string('button_primary_link')->default('/customer/single-order');
            $table->string('button_secondary_text')->default('Lacak Kiriman');
            $table->string('button_secondary_link')->default('#');
            $table->string('right_side_image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('hero_sections');
    }
};
