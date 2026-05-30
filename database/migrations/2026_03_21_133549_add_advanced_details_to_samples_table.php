<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('samples', function (Blueprint $table) {
            $table->string('sampling_location')->nullable(); // Alındığı Yer
            $table->string('coordinate_x')->nullable();      // Koordinat X
            $table->string('coordinate_y')->nullable();      // Koordinat Y
            $table->dateTime('sampling_start_date')->nullable(); // Alış Başlangıç
            $table->dateTime('sampling_end_date')->nullable();   // Alış Bitiş
            $table->string('sampling_purpose')->nullable();  // Alma Amacı
            $table->string('sampling_standard')->nullable(); // Alma Standardı
            $table->string('sampling_method')->nullable();   // Alma Yöntemi
            $table->string('packaging_type')->nullable();    // Ambalaj/Geliş Şekli
            $table->string('is_protected')->nullable();      // Korumalı Mı? (Evet/Hayır)
            $table->string('transport_method')->nullable();  // Nasıl Taşındı?
            $table->string('seal_number')->nullable();       // Mühür Numarası
            $table->string('total_volume')->nullable();      // Toplam Hacmi
            $table->string('environment_temp')->nullable();  // Ortam Koşulları °C
            $table->string('has_witness_sample')->nullable();// Şahit Numune Var mı?
            $table->string('witness_seal_number')->nullable(); // Şahit Mühür
            $table->string('report_number')->nullable();     // Tutanak Numarası
            $table->text('pre_treatments')->nullable();      // Uygulanan İşlemler
        });
    }

    public function down()
    {
        Schema::table('samples', function (Blueprint $table) {
            $table->dropColumn([
                'sampling_location', 'coordinate_x', 'coordinate_y', 'sampling_start_date', 'sampling_end_date', 
                'sampling_purpose', 'sampling_standard', 'sampling_method', 'packaging_type', 'is_protected', 
                'transport_method', 'seal_number', 'total_volume', 'environment_temp', 'has_witness_sample', 
                'witness_seal_number', 'report_number', 'pre_treatments'
            ]);
        });
    }
};