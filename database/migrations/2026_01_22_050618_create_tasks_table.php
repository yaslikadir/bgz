<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. Ana Görev Tablosu
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // Görev Kodu (TSK-2026-001)
            $table->string('title'); // Görev Tanımı
            $table->longText('description')->nullable(); // Açıklama (HTML)
            
            // İlişkiler (Nullable çünkü her görev bir müşteriye bağlı olmak zorunda değil)
            $table->foreignId('created_by')->constrained('users'); // Atayan
            $table->foreignId('customer_id')->nullable()->constrained('customers');
            $table->foreignId('offer_id')->nullable()->constrained('offers');
            $table->foreignId('measurement_plan_id')->nullable()->constrained('measurement_plans');

            // Durum ve Tipler
            $table->string('type')->nullable(); // Toplantı, Yazılım, Destek vs.
            $table->string('status')->default('Bekliyor'); // Bekliyor, İşlemde, Tamamlandı
            $table->string('priority')->default('Orta'); // Düşük, Orta, Yüksek

            // Tarihler
            $table->dateTime('start_date');
            $table->dateTime('due_date')->nullable(); // Tahmini Bitiş
            $table->dateTime('reminder_date')->nullable();
            $table->dateTime('actual_end_date')->nullable(); // Gerçekleşen Bitiş

            // Diğer
            $table->integer('progress')->default(0); // Tamamlanma Yüzdesi (%)
            $table->boolean('is_calendar')->default(false); // Ajandaya Ekle

            $table->timestamps();
            $table->softDeletes();
        });

        // 2. Sorumlular İçin Pivot Tablo (Çoklu Seçim)
        Schema::create('task_responsibles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained('tasks')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        });

        // 3. Bilgilendirilecekler İçin Pivot Tablo (Çoklu Seçim - CC)
        Schema::create('task_observers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained('tasks')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('task_observers');
        Schema::dropIfExists('task_responsibles');
        Schema::dropIfExists('tasks');
    }
};