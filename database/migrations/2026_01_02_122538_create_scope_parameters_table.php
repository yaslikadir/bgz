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
    Schema::create('scope_parameters', function (Blueprint $table) {
        $table->id();
        $table->foreignId('scope_type_id')->constrained('scope_types')->onDelete('cascade');
        $table->string('name'); // Parametre Adı
        $table->decimal('gov_price', 15, 2)->default(0); // Bakanlık Asg. Fiyatı
        $table->decimal('external_price', 15, 2)->default(0); // Dış Fiyatı
        $table->string('analysis_methods')->nullable(); // Analiz Metotları
        $table->string('analysis_techniques')->nullable(); // Analiz Yöntemleri
        $table->string('storage_conditions')->nullable(); // Saklama Koşulları
        $table->boolean('needs_sample')->default(true); // Numune Gerekir mi?
        $table->boolean('is_active')->default(true); // Aktif mi?
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scope_parameters');
    }
};
