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
    Schema::create('training_requests', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Talep eden personel
        $table->string('subject'); // Eğitim Konusu (Örn: "Cihaz Bakım Eğitimi")
        $table->text('description')->nullable(); // Neden istiyor?
        $table->enum('priority', ['Normal', 'Acil'])->default('Normal'); // Öncelik
        $table->enum('status', ['Pending', 'Approved', 'Planned', 'Rejected'])->default('Pending'); // Durum
        $table->text('admin_note')->nullable(); // Yöneticinin notu (Örn: "Yıllık plana eklendi")
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('training_requests');
    }
};
