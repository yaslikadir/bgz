<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('analysis_methods', function (Blueprint $table) {
            $table->id();
            $table->string('code')->index(); // Örn: M-001 (Gruplamak için aynı kalır)
            $table->string('name'); // Örn: HPLC ile Kafein Tayini
            
            // Versiyon Takibi
            $table->integer('version')->default(1); // 1, 2, 3...
            $table->enum('status', ['Draft', 'Pending', 'Published', 'Archived'])->default('Draft');
            
            // İçerik ve Protokol
            $table->longText('description')->nullable(); // Kısa açıklama
            $table->longText('procedure')->nullable(); // Adım adım yapılış (HTML Editor)
            $table->longText('equipment_needs')->nullable(); // Gerekli cihazlar/malzemeler
            $table->longText('chemical_needs')->nullable(); // Gerekli kimyasallar
            $table->text('calculation_formula')->nullable(); // Hesaplama formülü
            
            // İlişkiler ve Log
            $table->foreignId('created_by')->constrained('users'); // Hazırlayan
            $table->foreignId('approved_by')->nullable()->constrained('users'); // Onaylayan
            $table->timestamp('approved_at')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('analysis_methods');
    }
};