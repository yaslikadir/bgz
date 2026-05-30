<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('suppliers', function (Blueprint $table) {
            
            // 1. KRİTİK MÜDAHALE: Eğer 'tax_no' yoksa önce onu oluştur!
            if (!Schema::hasColumn('suppliers', 'tax_no')) {
                $table->string('tax_no')->nullable();
            }

            // 2. ŞİMDİ YENİ SÜTUNLARI EKLE
            // 'after' kullanmıyoruz ki MySQL sıralama hatası vermesin.
            
            if (!Schema::hasColumn('suppliers', 'has_tax_plate')) {
                $table->boolean('has_tax_plate')->default(false);
            }

            // Dosyada muhtemelen olan diğer sütunları da buraya güvenli ekliyoruz
            // (Tahmini dosya yükleme bayrakları)
            $columns = [
                'has_signature_circular',   // İmza Sirküleri
                'has_trade_registry',       // Ticaret Sicil Gazetesi
                'has_activity_certificate', // Faaliyet Belgesi
                'has_iso_files'             // ISO Belgeleri
            ];

            foreach ($columns as $col) {
                if (!Schema::hasColumn('suppliers', $col)) {
                    $table->boolean($col)->default(false);
                }
            }
        });
    }

    public function down()
    {
        Schema::table('suppliers', function (Blueprint $table) {
            $columns = ['has_tax_plate', 'has_signature_circular', 'has_trade_registry', 'has_activity_certificate', 'has_iso_files'];
            foreach ($columns as $col) {
                if (Schema::hasColumn('suppliers', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};