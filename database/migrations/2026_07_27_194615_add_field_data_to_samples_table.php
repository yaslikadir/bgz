<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('samples', function (Blueprint $table) {
        // Saha verilerini JSON olarak tutacağımız yeni zehir kolonumuz
        $table->json('field_data')->nullable()->after('analysis_summary');
    });
}

public function down()
{
    Schema::table('samples', function (Blueprint $table) {
        $table->dropColumn('field_data');
    });
}
};
