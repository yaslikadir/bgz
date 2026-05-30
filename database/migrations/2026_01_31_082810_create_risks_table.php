<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('risks', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // Örn: RİSK-2025-001
            
            // Risk mi Fırsat mı? (ISO 17025 Madde 8.5 gereği ikisi de olmalı)
            $table->enum('type', ['Risk', 'Opportunity'])->default('Risk');
            
            // Özellikler - Madde 1
            $table->string('category'); // Üretim, Ekipman, Çevre, İSG, İtibar vb.
            $table->text('description'); // Riskin tanımı
            $table->text('source')->nullable(); // Riskin kaynağı
            $table->text('potential_impact'); // Olası etkisi
            $table->foreignId('department_id')->nullable()->constrained('departments'); // İlgili departman

            // Değerlendirme ve Puanlama - Madde 2
            // 1 (Çok Düşük) - 5 (Çok Yüksek) arası puanlama
            $table->integer('probability')->default(1); // Olasılık (P)
            $table->integer('impact')->default(1); // Şiddet/Etki (I)
            $table->integer('risk_score')->default(1); // Skor = P x I (Otomatik hesaplanacak)
            
            // Skor seviyesi (Düşük, Orta, Yüksek, Kritik)
            $table->string('risk_level')->default('Low'); 

            // Yönetim
            $table->enum('status', ['Open', 'In_Progress', 'Monitoring', 'Closed', 'Cancelled'])->default('Open');
            $table->foreignId('owner_id')->constrained('users'); // Riskin sahibi/sorumlusu
            $table->foreignId('created_by')->constrained('users'); // Kaydı açan
            
            $table->date('review_date')->nullable(); // Bir sonraki gözden geçirme tarihi (Madde 2 - İzleme)
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('risks');
    }
};