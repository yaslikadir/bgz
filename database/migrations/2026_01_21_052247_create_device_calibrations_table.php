<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('device_calibrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('device_id')->constrained()->cascadeOnDelete();
            $table->date('calibration_date');
            $table->date('valid_until'); // Geçerlilik Sonu
            $table->string('certificate_no')->nullable();
            $table->string('lab_name')->nullable(); // Kalibrasyonu Yapan Lab
            $table->string('result')->default('Geçti'); // Geçti, Kaldı, Şartlı
            $table->text('notes')->nullable();
            $table->string('document')->nullable(); // Sertifika Dosyası
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('device_calibrations');
    }
};
