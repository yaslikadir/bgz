<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('purchase_offers', function (Blueprint $table) {
            $table->id();
            
            // Hangi talep için teklif alındı?
            $table->foreignId('purchase_request_id')->constrained()->onDelete('cascade');
            
            // Hangi tedarikçi verdi?
            $table->foreignId('supplier_id')->constrained()->onDelete('cascade');
            
            // Fiyat ve Para Birimi
            $table->decimal('offer_price', 15, 2); 
            $table->string('currency', 3)->default('TRY'); // TRY, USD, EUR
            
            // Karşılaştırma Kriterleri
            $table->integer('delivery_time_days')->nullable(); // Kaç günde teslim eder?
            $table->date('valid_until')->nullable(); // Teklif geçerlilik tarihi
            
            // Teklif Durumu
            // Pending: Bekliyor, Accepted: Seçildi, Rejected: Reddedildi
            $table->enum('status', ['Pending', 'Accepted', 'Rejected'])->default('Pending');
            
            // Tedarikçinin gönderdiği PDF/Excel dosyası
            $table->string('offer_file')->nullable(); 
            
            // Yönetici/Satınalmacı Notları
            $table->text('admin_note')->nullable();
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('purchase_offers');
    }
};