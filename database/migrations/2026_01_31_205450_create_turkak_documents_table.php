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
    Schema::create('turkak_documents', function (Blueprint $table) {
        $table->id();
        $table->string('turkak_id')->nullable(); // TÜRKAK tarafındaki ID
        $table->string('file_id'); // Dosya Grubu ID'si (Senin 848... ile başlayan)
        $table->string('category_code')->nullable(); // T17, T18 vs.
        $table->string('file_name'); // Dosya Adı
        $table->string('file_type')->nullable(); // pdf, docx vs.
        $table->string('download_url')->nullable(); // İndirme linki
        $table->dateTime('uploaded_at')->nullable(); // Yüklenme tarihi
        $table->json('raw_data')->nullable(); // Gelen tüm veriyi yedekle
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('turkak_documents');
    }
};
