<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. ANA CAPA TABLOSU
        Schema::create('qms_capas', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // Örn: CAPA-2026-001
            
            // Kaynak Bilgisi
            $table->enum('source', ['Audit', 'Complaint', 'Risk', 'Incident', 'Other']);
            $table->unsignedBigInteger('audit_finding_id')->nullable(); // Eğer denetimden geliyorsa
            // $table->unsignedBigInteger('complaint_id')->nullable(); // İlerde şikayet modülü gelince açılır
            
            $table->string('subject'); // Konu
            $table->text('description'); // Uygunsuzluk Tanımı
            $table->unsignedBigInteger('department_id')->nullable(); // İlgili departman
            
            // Kök Neden Analizi
            $table->text('root_cause')->nullable();
            $table->text('immediate_action')->nullable(); // Acil Önlem (Yara bandı)
            
            // Yönetim
            $table->unsignedBigInteger('lead_user_id'); // Sorumlu kişi
            $table->enum('priority', ['Low', 'Medium', 'High', 'Critical'])->default('Medium');
            $table->enum('status', ['Opened', 'Root_Cause_Analysis', 'Action_Planning', 'Verification', 'Closed', 'Cancelled'])->default('Opened');
            
            $table->date('target_date')->nullable(); // Hedef Kapanış
            $table->date('closed_date')->nullable(); // Gerçekleşen Kapanış
            
            $table->timestamps();
            $table->softDeletes();
        });

        // 2. AKSİYONLAR (Görevler)
        Schema::create('qms_capa_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('capa_id')->constrained('qms_capas')->onDelete('cascade');
            
            $table->text('action_description'); // Yapılacak iş
            $table->unsignedBigInteger('responsible_user_id'); // Kim yapacak?
            $table->date('due_date'); // Son tarih
            
            $table->enum('status', ['Pending', 'In_Progress', 'Completed'])->default('Pending');
            $table->date('completed_at')->nullable();
            $table->text('completion_note')->nullable(); // Nasıl çözüldü?
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('qms_capa_actions');
        Schema::dropIfExists('qms_capas');
    }
};