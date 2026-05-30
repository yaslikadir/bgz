<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. SAMPLES TABLOSU KONTROLÜ (Yoksa Oluştur)
        if (!Schema::hasTable('samples')) {
            Schema::create('samples', function (Blueprint $table) {
                $table->id();
                // Temel alanları buraya ekleyelim (Eğer ana dosyan kayıpsa kurtarıcı olur)
                $table->string('barcode')->unique()->nullable();
                $table->string('customer_name')->nullable();
                $table->foreignId('offer_id')->nullable(); // Teklif bağlantısı
                $table->string('status')->default('Pending');
                
                // Hata veren sütunu da buraya baştan ekliyoruz
                $table->dateTime('accepted_at')->nullable();
                
                $table->timestamps();
                $table->softDeletes();
            });
        } 
        else {
            // Tablo zaten varsa, sadece eksik sütunu ekle (Alter Table)
            Schema::table('samples', function (Blueprint $table) {
                if (!Schema::hasColumn('samples', 'accepted_at')) {
                    $table->dateTime('accepted_at')->nullable();
                }
                // Diğer yönetim sütunlarını da güvenli ekleyelim
                if (!Schema::hasColumn('samples', 'analyst_id')) {
                    $table->foreignId('analyst_id')->nullable();
                }
            });
        }

        // 2. SAMPLE MANAGEMENT İLE İLGİLİ DİĞER TABLOLAR (Varsa buradadır)
        // Eğer bu dosyada sample_movements vb. başka tablolar da varsa onları buraya ekleyebilirsin.
        // Örneğin:
        /*
        if (!Schema::hasTable('sample_movements')) {
            Schema::create('sample_movements', function (Blueprint $table) {
                $table->id();
                $table->foreignId('sample_id')->constrained('samples')->onDelete('cascade');
                $table->string('action'); // Numune Kabul, Analize Başlandı vb.
                $table->timestamps();
            });
        }
        */
    }

    public function down()
    {
        // Geri alma işlemi (Opsiyonel, fresh yaparken çok kritik değil)
        // Schema::dropIfExists('samples');
    }
};