<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    // 1. Mevcut Plan Tablosuna Checklist Alanı Ekle
    Schema::table('emergency_plans', function (Blueprint $table) {
        $table->json('checklist_items')->nullable()->after('procedure'); // Yapılacak maddeler
    });

    // 2. Tatbikat Geçmişi Tablosu
    Schema::create('emergency_drills', function (Blueprint $table) {
        $table->id();
        $table->foreignId('emergency_plan_id')->constrained()->onDelete('cascade');
        $table->date('drill_date'); // Yapıldığı tarih
        $table->integer('duration_minutes')->nullable(); // Kaç dakika sürdü?
        $table->text('notes')->nullable(); // Genel değerlendirme
        $table->json('checklist_results')->nullable(); // Hangi madde geçti/kaldı?
        $table->foreignId('conducted_by')->constrained('users'); // Kim yaptı?
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emergency_drills');
    }
};
