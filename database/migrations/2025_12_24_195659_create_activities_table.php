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
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            
            // İlişkiler
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->foreignId('contact_id')->nullable()->constrained()->onDelete('set null');
            
            // Kayıt sahibi (Standardize: created_by)
            // HasPermissionScope trait'imiz bu sütuna göre "Kendi Kayıtları" filtresi yapar.
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade'); 
            
            // Görüşme Detayları
            $table->string('type'); // Telefon, Toplantı, E-posta, Saha Ziyareti vb.
            $table->string('subject'); // Görüşme Başlığı / Konusu
            $table->text('description')->nullable(); // Detaylı görüşme notları
            $table->dateTime('date'); // Görüşme Tarihi/Saati (Modeldeki 'date' alanıyla uyumlu)
            $table->string('status')->default('completed'); // Planlandı, Tamamlandı, İptal
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};