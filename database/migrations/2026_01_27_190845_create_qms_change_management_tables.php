<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. ANA DEĞİŞİKLİK TABLOSU
        Schema::create('qms_changes', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // CHG-2026-001
            
            // Talep Bilgileri
            $table->string('title'); // Konu
            $table->text('description'); // Mevcut Durum vs Yeni Durum
            $table->text('reason'); // Neden? (Yasal, Müşteri, Verimlilik)
            $table->enum('type', ['Procedure', 'Equipment', 'Software', 'Personnel', 'Facility', 'Other']);
            $table->enum('priority', ['Low', 'Medium', 'High', 'Critical']);
            
            // İlişkiler
            $table->unsignedBigInteger('request_user_id'); // Talep Eden
            $table->unsignedBigInteger('department_id')->nullable();
            
            // Süreç Yönetimi
            $table->enum('status', [
                'Draft',            // Taslak
                'Pending_Analysis', // Risk Analizi Bekliyor
                'Pending_Approval', // Onay Bekliyor
                'Approved',         // Onaylandı (Uygulama Başladı)
                'Rejected',         // Reddedildi
                'Completed',        // Tamamlandı (Doğrulama Bekliyor)
                'Closed'            // Kapatıldı
            ])->default('Draft');

            // Onay Bilgileri
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->dateTime('approved_at')->nullable();
            $table->text('rejection_reason')->nullable();

            // Sonuç Değerlendirme
            $table->text('verification_result')->nullable(); // İşe yaradı mı?
            $table->date('closed_date')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });

        // 2. RİSK ANALİZİ TABLOSU (Her değişiklik için birden fazla risk olabilir)
        Schema::create('qms_change_risks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('change_id')->constrained('qms_changes')->onDelete('cascade');
            
            $table->string('risk_description'); // Risk Nedir?
            $table->integer('probability'); // Olasılık (1-5)
            $table->integer('impact'); // Etki (1-5)
            $table->integer('risk_score'); // P x I
            $table->text('mitigation_plan')->nullable(); // Önlem (Ne yapacağız?)
            
            $table->timestamps();
        });

        // 3. AKSİYON PLANLARI (Eğitim, Revizyon vb.)
        Schema::create('qms_change_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('change_id')->constrained('qms_changes')->onDelete('cascade');
            
            $table->string('action_type'); // Training, Document_Revision, Purchase, Other
            $table->string('description'); // Yapılacak iş
            $table->unsignedBigInteger('responsible_user_id');
            $table->date('due_date');
            
            $table->enum('status', ['Pending', 'In_Progress', 'Completed'])->default('Pending');
            $table->dateTime('completed_at')->nullable();
            $table->text('completion_note')->nullable(); // Kanıt
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('qms_change_actions');
        Schema::dropIfExists('qms_change_risks');
        Schema::dropIfExists('qms_changes');
    }
};