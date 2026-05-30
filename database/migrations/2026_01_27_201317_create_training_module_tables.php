<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. EĞİTİM TANIMLARI (Kütüphane)
        Schema::create('trainings', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // TRN-001
            $table->string('title'); // ISO 17025 Temel Eğitim
            $table->text('description')->nullable();
            $table->enum('type', ['Internal', 'External', 'Online']); // İç, Dış, Online
            $table->integer('validity_months')->nullable(); // Kaç ay geçerli? (Periyodik tekrar için)
            $table->boolean('has_exam')->default(false); // Sınav var mı?
            $table->integer('passing_score')->default(70); // Geçme notu
            $table->timestamps();
            $table->softDeletes();
        });

        // 2. EĞİTİM MATERYALLERİ (Dosyalar)
        Schema::create('training_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_id')->constrained('trainings')->onDelete('cascade');
            $table->string('title');
            $table->string('file_path');
            $table->string('file_type'); // pdf, mp4, pptx
            $table->timestamps();
        });

        // 3. EĞİTİM PLANLAMA (Takvim)
        Schema::create('training_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_id')->constrained('trainings')->onDelete('cascade');
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->string('location')->nullable(); // Toplantı Odası 1 veya Zoom Linki
            $table->string('instructor'); // Eğitmen Adı
            $table->enum('status', ['Planned', 'Completed', 'Cancelled'])->default('Planned');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 4. PERSONEL EĞİTİM KAYITLARI (Katılım ve Sonuç)
        Schema::create('training_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_id')->constrained('training_plans')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            $table->boolean('attended')->default(false); // Katıldı mı?
            $table->dateTime('exam_date')->nullable(); // Sınav Tarihi
            $table->integer('exam_score')->nullable(); // Puan
            $table->enum('result', ['Pending', 'Passed', 'Failed', 'No_Exam'])->default('Pending');
            
            $table->string('certificate_path')->nullable(); // Oluşturulan sertifika
            $table->date('valid_until')->nullable(); // Sertifika Geçerlilik Tarihi
            
            $table->timestamps();
        });

        // 5. SORU HAVUZU
        Schema::create('exam_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_id')->constrained('trainings')->onDelete('cascade');
            $table->text('question_text');
            $table->enum('type', ['Multiple_Choice', 'True_False']);
            $table->integer('points')->default(10); // Soru puanı
            $table->timestamps();
        });

        // 6. CEVAP SEÇENEKLERİ
        Schema::create('exam_question_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained('exam_questions')->onDelete('cascade');
            $table->string('option_text'); // A şıkkı, B şıkkı...
            $table->boolean('is_correct')->default(false); // Doğru cevap mı?
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_question_options');
        Schema::dropIfExists('exam_questions');
        Schema::dropIfExists('training_records');
        Schema::dropIfExists('training_plans');
        Schema::dropIfExists('training_materials');
        Schema::dropIfExists('trainings');
    }
};