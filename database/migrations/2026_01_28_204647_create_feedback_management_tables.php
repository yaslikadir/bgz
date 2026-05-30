<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. FORM TANIMLARI (Anket veya Şikayet Formu Başlığı)
        Schema::create('feedback_forms', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Örn: "Müşteri Şikayet Formu", "2024 Memnuniyet Anketi"
            $table->string('slug')->unique(); // URL için: "sikayet-formu", "memnuniyet-anketi"
            $table->enum('type', ['Complaint', 'Satisfaction', 'Suggestion'])->default('Complaint'); // Tür
            $table->text('description')->nullable(); // Formun üstündeki açıklama yazısı
            $table->boolean('is_active')->default(true); // Yayında mı?
            $table->timestamps();
            $table->softDeletes();
        });

        // 2. FORM ALANLARI (Sorular / Inputlar)
        Schema::create('feedback_form_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('feedback_form_id')->constrained('feedback_forms')->onDelete('cascade');
            $table->string('label'); // Soru metni: "Şikayet Konusu", "Hizmetimizden memnun musunuz?"
            $table->string('name'); // HTML name: "subject", "rating"
            $table->string('type'); // text, textarea, select, radio, file, rating
            $table->json('options')->nullable(); // Select veya Radio ise seçenekler ["Kötü", "Orta", "İyi"]
            $table->boolean('is_required')->default(false); // Zorunlu mu?
            $table->integer('order')->default(0); // Sıralama
            $table->timestamps();
        });

        // 3. GELEN GERİ BİLDİRİMLER (Submissions)
        Schema::create('feedbacks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('feedback_form_id')->constrained('feedback_forms')->onDelete('cascade');
            
            // İzlenebilirlik İçin (ISO 17025 Şartı)
            $table->string('tracking_code')->unique(); // Müşteriye verilecek takip kodu (Örn: FB-2024-001)
            
            // Temel Müşteri Bilgileri (Formdan bağımsız tutuyoruz ki kolay erişelim)
            $table->string('guest_name')->nullable();
            $table->string('guest_email')->nullable();
            $table->string('guest_phone')->nullable();
            
            // Dinamik Cevaplar (Formdaki tüm diğer veriler burada JSON olarak duracak)
            $table->json('data'); 

            // Süreç Yönetimi
            $table->string('status')->default('Pending'); // Pending, Reviewing, Investigating, Resolved, Cancelled
            $table->string('priority')->default('Normal'); // Low, Normal, High, Critical
            
            // Atama (İlgili Departman/Kişi)
            $table->foreignId('assigned_user_id')->nullable()->constrained('users');
            
            $table->timestamps();
            $table->softDeletes();
        });

        // 4. SÜREÇ TARİHÇESİ (Loglama ve İzlenebilirlik)
        Schema::create('feedback_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('feedback_id')->constrained('feedbacks')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users'); // İşlemi yapan personel
            $table->string('action'); // "Status Changed", "Note Added", "Department Assigned"
            $table->text('description')->nullable(); // Detay
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('feedback_activities');
        Schema::dropIfExists('feedbacks');
        Schema::dropIfExists('feedback_form_fields');
        Schema::dropIfExists('feedback_forms');
    }
};