<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. DENETİM PLANLARI (Yıllık Planlar)
        Schema::create('qms_audit_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Örn: 2026 İç Denetim Planı
            $table->string('year', 4);
            $table->enum('status', ['Draft', 'Published', 'Closed'])->default('Draft');
            $table->unsignedBigInteger('created_by');
            $table->timestamps();
            $table->softDeletes();
        });

        // 2. DENETİMLER (Tekil Denetim Kayıtları)
        Schema::create('qms_audits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('audit_plan_id')->constrained('qms_audit_plans')->onDelete('cascade');
            $table->enum('type', ['Internal', 'External', 'Supplier']); // İç, Dış, Tedarikçi
            $table->string('code')->unique(); // Örn: AUD-2026-001
            $table->string('title'); // Örn: Üretim Hattı Denetimi
            $table->date('planned_date');
            $table->date('performed_date')->nullable();
            
            // Kim denetlenecek? (Departman veya Tedarikçi)
            $table->unsignedBigInteger('department_id')->nullable(); 
            $table->unsignedBigInteger('supplier_id')->nullable(); 
            
            // Baş Denetçi
            $table->unsignedBigInteger('lead_auditor_id'); 
            
            $table->enum('status', ['Planned', 'In_Progress', 'Completed', 'Cancelled'])->default('Planned');
            $table->text('scope')->nullable(); // Denetim Kapsamı
            $table->text('summary')->nullable(); // Yönetici Özeti
            $table->timestamps();
            $table->softDeletes();
        });

        // 3. DENETÇİLER (Many-to-Many: Bir denetimde birden fazla denetçi olabilir)
        Schema::create('qms_audit_auditors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('audit_id')->constrained('qms_audits')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('role', ['Lead', 'Auditor', 'Observer'])->default('Auditor');
        });

        // 4. SORU LİSTELERİ (Checklists - Şablonlar)
        Schema::create('qms_audit_checklists', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Örn: ISO 9001:2015 Soru Listesi
            $table->string('type')->nullable(); // Süreç, Sistem, Ürün
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 5. SORULAR
        Schema::create('qms_audit_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('checklist_id')->constrained('qms_audit_checklists')->onDelete('cascade');
            $table->text('question');
            $table->string('reference_standard')->nullable(); // Örn: ISO 9001 Madde 4.2
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        // 6. DENETİM - CHECKLIST EŞLEŞMESİ (Hangi denetimde hangi sorular sorulacak)
        // Bir denetimde birden fazla checklist kullanılabilir.
        Schema::create('qms_audit_checklist_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('audit_id')->constrained('qms_audits')->onDelete('cascade');
            $table->foreignId('checklist_id')->constrained('qms_audit_checklists')->onDelete('cascade');
        });

        // 7. BULGULAR / CEVAPLAR (Audit Findings)
        Schema::create('qms_audit_findings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('audit_id')->constrained('qms_audits')->onDelete('cascade');
            $table->foreignId('question_id')->nullable()->constrained('qms_audit_questions'); // Sorudan bağımsız da bulgu girilebilir
            
            $table->enum('type', ['Conformity', 'NonConformity', 'Opportunity', 'Observation']); // Uygun, Uygunsuzluk, Fırsat, Gözlem
            $table->enum('severity', ['Major', 'Minor', 'Critical'])->nullable(); // Uygunsuzluk ise derecesi
            
            $table->text('finding_details'); // Bulgu detayı
            $table->text('evidence')->nullable(); // Kanıt açıklaması
            $table->string('attachment_path')->nullable(); // Fotoğraf/Dosya yolu
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('qms_audit_findings');
        Schema::dropIfExists('qms_audit_checklist_assignments');
        Schema::dropIfExists('qms_audit_questions');
        Schema::dropIfExists('qms_audit_checklists');
        Schema::dropIfExists('qms_audit_auditors');
        Schema::dropIfExists('qms_audits');
        Schema::dropIfExists('qms_audit_plans');
    }
};