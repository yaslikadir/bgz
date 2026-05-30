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
    Schema::create('supplier_evaluations', function (Blueprint $table) {
        $table->id();
        $table->foreignId('supplier_id')->constrained()->onDelete('cascade');
        $table->foreignId('evaluator_id')->constrained('users'); // Değerlendiren
        $table->date('evaluation_date');
        
        // Puanlar (0-100)
        $table->integer('score_technical')->default(0); // Teknik Uygunluk (30)
        $table->integer('score_cert')->default(0);      // Sertifikasyon (20)
        $table->integer('score_quality')->default(0);   // Kalite (20)
        $table->integer('score_delivery')->default(0);  // Teslimat (15)
        $table->integer('score_docs')->default(0);      // Dokümantasyon (10)
        $table->integer('score_complaint')->default(0); // Şikayet (-5 düşülebilir veya 5 puan)
        
        $table->integer('total_score'); // Toplam Puan
        $table->string('result'); // Onaylı / Şartlı / Red
        $table->text('comments')->nullable();
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('supplier_evaluations');
    }
};
