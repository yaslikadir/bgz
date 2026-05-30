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
    Schema::create('qms_change_attachments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('change_id')->constrained('qms_changes')->onDelete('cascade');
        $table->string('file_name'); // Kullanıcının gördüğü isim
        $table->string('file_path'); // Sunucudaki yol
        $table->string('file_type')->nullable(); // pdf, png, docx
        $table->unsignedBigInteger('uploaded_by'); // Kim yükledi?
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qms_change_attachments');
    }
};
