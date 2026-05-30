<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. DOKÜMAN KLASÖRLERİ / KATEGORİLERİ (Sınıflandırma İçin)
        Schema::create('qms_document_folders', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('parent_id')->nullable()->constrained('qms_document_folders')->onDelete('cascade');
            $table->string('code_prefix')->nullable(); // Örn: PR, TL (Otomatik kodlama için)
            
            // Yetkilendirme (Hangi roller görebilir/düzenleyebilir?)
            // JSON olarak saklayacağız: ['view' => [1, 2], 'edit' => [1]]
            $table->json('access_rules')->nullable(); 
            $table->timestamps();
        });

        // 2. DOKÜMAN ANA KAYDI (Master Data)
        Schema::create('qms_documents', function (Blueprint $table) {
            $table->id();
            $table->string('document_code')->unique(); // Örn: PR-001
            $table->string('name');
            $table->foreignId('folder_id')->constrained('qms_document_folders');
            
            // Gizlilik ve Veri Koruma
            $table->enum('security_level', ['Public', 'Internal', 'Confidential', 'Restricted'])->default('Internal');
            
            // Arşivleme Politikası
            $table->integer('retention_period_years')->default(5); // Kaç yıl saklanacak?
            $table->boolean('auto_archive')->default(true); // Süresi dolunca oto-arşivle
            
            // Genel Durum
            $table->enum('status', ['Draft', 'InReview', 'Published', 'Archived', 'Obsolete'])->default('Draft');
            
            $table->foreignId('owner_id')->constrained('users'); // Doküman Sahibi
            $table->timestamps();
            $table->softDeletes(); // Silme Yönetimi (Tamamen silinmez, işaretlenir)
        });

        // 3. DOKÜMAN VERSİYONLARI (Versiyon Kontrol & Revizyon Yönetimi)
        Schema::create('qms_document_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained('qms_documents')->onDelete('cascade');
            
            $table->string('version_no'); // 0.1, 1.0, 1.1
            $table->string('file_path');  // Şifreli dosya yolu
            $table->string('file_hash');  // Dosya bütünlüğü için (Integrity Check)
            
            // Revizyon Yönetimi
            $table->text('revision_reason')->nullable(); // Neden değişti?
            $table->json('change_logs')->nullable(); // Hangi alanlar değişti?
            
            // Tarihler
            $table->date('valid_from')->nullable(); // Yürürlük Tarihi
            $table->date('valid_until')->nullable(); // Geçerlilik Sonu
            
            $table->foreignId('created_by')->constrained('users'); // Revize eden
            $table->foreignId('approved_by')->nullable()->constrained('users'); // Onaylayan
            
            $table->boolean('is_current')->default(false); // Şu anki geçerli versiyon mu?
            
            $table->timestamps();
        });

        // 4. ONAY AKIŞI (Onay Akışı Tanımlama)
        Schema::create('qms_document_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_version_id')->constrained('qms_document_versions')->onDelete('cascade');
            $table->foreignId('user_id')->constrained(); // Onaylayacak Kişi
            $table->integer('order')->default(1); // Onay sırası
            
            $table->enum('status', ['Pending', 'Approved', 'Rejected'])->default('Pending');
            $table->text('comments')->nullable(); // Red sebebi veya not
            $table->timestamp('action_date')->nullable(); // Ne zaman onayladı?
            
            $table->timestamps();
        });

        // 5. DAĞITIM VE OKUMA LİSTESİ (Doküman Dağıtımı)
        Schema::create('qms_document_distributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_version_id')->constrained('qms_document_versions')->onDelete('cascade');
            
            // Kime dağıtıldı? (Kişi veya Departman)
            $table->foreignId('user_id')->nullable()->constrained();
            $table->foreignId('department_id')->nullable()->constrained();
            
            $table->boolean('is_read_required')->default(true); // Okuma zorunlu mu?
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable(); // Ne zaman okudu?
            
            $table->timestamps();
        });

        // 6. ERİŞİM VE İZLEME LOGLARI (Audit Trail / Denetim İzi)
        Schema::create('qms_document_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained('qms_documents');
            $table->foreignId('user_id')->nullable()->constrained();
            
            $table->string('action'); // VIEW, DOWNLOAD, PRINT, REVISE, APPROVE, ARCHIVE
            $table->text('details')->nullable(); // Hangi versiyon, hangi IP?
            $table->ipAddress('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('qms_document_logs');
        Schema::dropIfExists('qms_document_distributions');
        Schema::dropIfExists('qms_document_approvals');
        Schema::dropIfExists('qms_document_versions');
        Schema::dropIfExists('qms_documents');
        Schema::dropIfExists('qms_document_folders');
    }
};