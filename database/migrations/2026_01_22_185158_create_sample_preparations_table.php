<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('sample_preparations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sample_id')->constrained('samples')->onDelete('cascade');
            
            // Ön İşlem Türü (Örn: Öğütme, Mikrodalga Yakma, Süzme, Ekstraksiyon)
            $table->string('process_name'); 
            
            // Hangi Analiz İçin Yapılıyor? (Opsiyonel - Eğer spesifik bir parametre içinse)
            // Eğer tüm numune için genel bir hazırlıksa boş kalabilir.
            $table->foreignId('offer_item_id')->nullable()->constrained('offer_items');

            // Sorumlu Personel (Laborant)
            $table->foreignId('technician_id')->nullable()->constrained('users'); 
            
            // Kullanılan Cihaz (Örn: Etüv, Santrifüj)
            $table->foreignId('device_id')->nullable()->constrained('devices');

            // Süreç Takibi
            $table->dateTime('started_at')->nullable(); // Başlama
            $table->dateTime('completed_at')->nullable(); // Bitiş
            $table->string('status')->default('Bekliyor'); // Bekliyor, İşlemde, Tamamlandı

            // İşlem Detayları
            $table->string('method_used')->nullable(); // Örn: EPA 3051A
            $table->text('consumables_used')->nullable(); // Örn: 50ml Nitrik Asit
            $table->text('observations')->nullable(); // Örn: "Numune işlem sırasında köpürdü."
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('sample_preparations');
    }
};