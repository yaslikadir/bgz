<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
{
    Schema::table('emergency_drills', function (Blueprint $table) {
        $table->time('drill_time')->nullable()->after('drill_date'); // Tatbikat Saati
        $table->string('drill_type')->nullable()->after('drill_time'); // Haberli, Habersiz, Masa Başı vs.
    });
}

public function down()
{
    Schema::table('emergency_drills', function (Blueprint $table) {
        $table->dropColumn(['drill_time', 'drill_type']);
    });
}
};
