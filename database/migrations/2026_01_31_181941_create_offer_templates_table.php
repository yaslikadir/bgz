<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offer_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Şablon Adı (Örn: Standart Teklif)
            $table->longText('content')->nullable(); // Şablon İçeriği (HTML/Text)
            $table->string('type')->default('proposal'); // proposal, contract vb.
            $table->boolean('is_active')->default(true); // Aktif/Pasif
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offer_templates');
    }
};