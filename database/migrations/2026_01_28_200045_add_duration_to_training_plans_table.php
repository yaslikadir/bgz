<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('training_plans', function (Blueprint $table) {
        $table->integer('duration_hours')->nullable()->after('end_date'); // Örn: 4 (Saat)
    });
}

public function down()
{
    Schema::table('training_plans', function (Blueprint $table) {
        $table->dropColumn('duration_hours');
    });
}
};
