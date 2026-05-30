<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('measurement_plans', function (Blueprint $table) {
        $table->id();
        $table->string('plan_code')->unique(); // PLN-2026-001
        $table->foreignId('offer_id')->constrained()->onDelete('cascade'); // Hangi teklif?
        $table->foreignId('user_id')->constrained('users'); // Görevli Personel (Atanan)
        $table->date('start_date');
        $table->date('end_date');
        $table->enum('status', ['Planlandı', 'Devam Ediyor', 'Tamamlandı', 'İptal'])->default('Planlandı');
        $table->text('description')->nullable(); // Açıklama
        $table->string('attachment')->nullable(); // Dosya Ekleme
        $table->timestamps();
        $table->softDeletes();
    });

    // Planda kullanılacak cihazlar (Çoka-Çok İlişki)
    Schema::create('measurement_plan_device', function (Blueprint $table) {
        $table->id();
        $table->foreignId('measurement_plan_id')->constrained()->onDelete('cascade');
        $table->foreignId('device_id')->constrained()->onDelete('cascade');
        $table->timestamps();
    });
}
};
