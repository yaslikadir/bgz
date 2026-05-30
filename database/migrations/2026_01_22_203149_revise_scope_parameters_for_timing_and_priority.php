<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('scope_parameters', function (Blueprint $table) {
            // Eski 'tat' alanını kaldırıp yerine daha detaylı yapı kuruyoruz
            $table->dropColumn('tat');

            // Yeni Süre Yapısı
            $table->integer('analysis_duration')->default(3)->after('limit_max'); // Örn: 3, 24, 2
            $table->enum('duration_unit', ['Saat', 'Gün', 'Hafta'])->default('Gün')->after('analysis_duration'); // Birim

            // Önceliklendirme (Eksik Madde)
            $table->boolean('can_be_urgent')->default(false)->after('duration_unit'); // Acil talep edilebilir mi?
        });
    }

    public function down()
    {
        Schema::table('scope_parameters', function (Blueprint $table) {
            $table->integer('tat')->default(3);
            $table->dropColumn(['analysis_duration', 'duration_unit', 'can_be_urgent']);
        });
    }
};