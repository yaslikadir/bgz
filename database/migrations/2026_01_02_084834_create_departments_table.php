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
        // KRİTİK REVİZE: Eğer tablo zaten varsa hata verme, yoksa oluştur.
        if (!Schema::hasTable('departments')) {
            Schema::create('departments', function (Blueprint $table) {
                $table->id();
                
                // Departman Bilgileri
                // Level 2 (Grup Yetkisi) filtrelerinde bu alan mermi gibi hızlı çalışmalı.
                $table->string('name')->index(); 
                $table->string('code')->unique(); // Örn: SAT-PAZ, ARGE-LAB
                
                // Durum Kontrolü
                // Boolean alanlarda default(true) kullanmak veri bütünlüğünü sağlar.
                $table->boolean('is_active')->default(true)->index();
                
                $table->timestamps();
                
                // ERP Standartı: Yumuşak Silme (SoftDeletes)
                // Daha önceki SQL hatasında eksik olan bu sütun şimdi mühürlendi.
                $table->softDeletes(); 
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};