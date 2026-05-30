<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('user_logs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // İşlemi yapan kullanıcı
        $table->string('action');      // İşlem tipi (Giriş, Güncelleme, Pasife Alma vb.)
        $table->text('description');   // Detaylı açıklama
        $table->string('ip_address')->nullable();
        $table->string('user_agent')->nullable(); // Tarayıcı bilgisi
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_logs');
    }
};
