<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. ANALİZ BİRİMLERİ (mg/L, kob/g, %, pH vb.)
        Schema::create('analysis_units', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Örn: Miligram/Litre
            $table->string('symbol'); // Örn: mg/L
            $table->timestamps();
        });

        // 2. ANALİZ PARAMETRELERİ (Esas Tanımlama Tablosu)
        Schema::create('analysis_parameters', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Örn: Demir (Fe) Analizi
            $table->string('method_name')->nullable(); // Örn: EPA 3051A (Metot Yönetimi modülüyle sonra bağlanabilir)
            
            // İlişkiler
            $table->foreignId('unit_id')->nullable()->constrained('analysis_units');
            
            // Planlama ve Süreç Verileri
            $table->integer('tat')->default(3); // Turn-Around-Time (Tahmini Sonuçlanma Süresi - Gün)
            $table->decimal('price', 10, 2)->default(0.00); // Analiz Fiyatı
            $table->boolean('is_accredited')->default(false); // Akredite mi? (TURKAK vb.)
            
            // Referans ve Limitler (Standart Değerler)
            $table->string('standard_ref')->nullable(); // Örn: TS 266 (İçme Suyu Standardı)
            $table->string('limit_min')->nullable(); // Alt Limit
            $table->string('limit_max')->nullable(); // Üst Limit
            $table->text('description')->nullable(); // Açıklama

            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('analysis_parameters');
        Schema::dropIfExists('analysis_units');
    }
};