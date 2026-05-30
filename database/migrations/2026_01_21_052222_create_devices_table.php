<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Cihaz Adı
            $table->string('brand')->nullable(); // Marka
            $table->string('model')->nullable(); // Model
            $table->string('serial_no')->unique()->nullable(); // Seri No
            $table->string('inventory_no')->unique(); // Envanter/Demirbaş No
            $table->string('location')->nullable(); // Bulunduğu Yer (Lab A, Depo vb.)
            
            // Sorumlu Personel (User tablosuna)
            $table->foreignId('responsible_id')->nullable()->constrained('users')->nullOnDelete();
            
            // Durum: Aktif, Bakımda, Arızalı, Kalibrasyonda, Pasif
            $table->string('status')->default('Aktif'); 
            
            $table->date('purchase_date')->nullable(); // Satın Alma Tarihi
            $table->date('warranty_end_date')->nullable(); // Garanti Bitiş
            
            // Periyotlar (Gün cinsinden)
            $table->integer('maintenance_period_days')->nullable(); // Bakım Periyodu
            $table->integer('calibration_period_days')->nullable(); // Kalibrasyon Periyodu
            
            $table->date('last_maintenance_date')->nullable(); // Son Bakım
            $table->date('next_maintenance_date')->nullable(); // Gelecek Bakım
            
            $table->date('last_calibration_date')->nullable(); // Son Kalibrasyon
            $table->date('next_calibration_date')->nullable(); // Gelecek Kalibrasyon

            $table->text('technical_specs')->nullable(); // Teknik Özellikler (JSON veya Text)
            $table->string('image')->nullable(); // Cihaz Fotoğrafı
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};