<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('scope_parameters', function (Blueprint $table) {
            // Analiz Modülü için Gerekli Yeni Alanlar
            $table->string('unit')->nullable()->after('name'); // Birim (mg/L vb.)
            $table->string('limit_min')->nullable()->after('unit'); // Alt Limit
            $table->string('limit_max')->nullable()->after('limit_min'); // Üst Limit
            $table->string('standard_ref')->nullable()->after('limit_max'); // Standart (TS 266)
            $table->integer('tat')->default(3)->after('standard_ref'); // Süre (Gün)
            $table->boolean('is_accredited')->default(false)->after('tat'); // Akredite mi?
        });
    }

    public function down()
    {
        Schema::table('scope_parameters', function (Blueprint $table) {
            $table->dropColumn(['unit', 'limit_min', 'limit_max', 'standard_ref', 'tat', 'is_accredited']);
        });
    }
};