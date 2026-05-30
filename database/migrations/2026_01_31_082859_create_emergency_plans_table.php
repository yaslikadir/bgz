<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('emergency_plans', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Örn: Yangın Acil Durum Planı
            $table->text('scenario'); // Senaryo tanımı
            $table->text('procedure'); // Müdahale ve Tahliye Prosedürü (HTML veya Text)
            
            // Ekip ve Sorumlular (JSON olarak tutabiliriz veya text)
            $table->text('response_team')->nullable(); // Acil Müdahale Ekibi isimleri
            
            $table->integer('drill_frequency_months')->default(12); // Tatbikat sıklığı (Ayda bir)
            $table->date('last_drill_date')->nullable(); // Son tatbikat tarihi
            $table->date('next_drill_date')->nullable(); // Sonraki tatbikat tarihi
            
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('emergency_plans');
    }
};