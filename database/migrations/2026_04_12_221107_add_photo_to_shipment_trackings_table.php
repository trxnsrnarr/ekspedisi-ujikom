// database/migrations/xxxx_add_photo_to_shipment_trackings_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('shipment_trackings', function (Blueprint $table) {
            $table->string('photo')->nullable()->after('description');
        });
    }

    public function down()
    {
        Schema::table('shipment_trackings', function (Blueprint $table) {
            $table->dropColumn('photo');
        });
    }
};