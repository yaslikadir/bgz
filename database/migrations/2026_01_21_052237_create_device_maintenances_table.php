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
        Schema::create('device_maintenances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('device_id')->constrained()->cascadeOnDelete();
            $table->string('type')->default('Periyodik'); // Periyodik, Arıza Sonrası, Önleyici
            $table->date('maintenance_date');
            $table->text('description')->nullable(); // Yapılan İşlemler
            $table->string('performed_by')->nullable(); // Yapan Kişi/Firma
            $table->string('result')->default('Başarılı'); // Başarılı, Sorunlu, Parça Değişti
            $table->decimal('cost', 10, 2)->default(0); // Maliyet
            $table->string('document')->nullable(); // Bakım Formu Dosyası
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('device_maintenances');
    }
};
