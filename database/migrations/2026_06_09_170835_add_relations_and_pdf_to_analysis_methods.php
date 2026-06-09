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
        // 1. analysis_methods tablosuna PDF sütunu ekleme
        Schema::table('analysis_methods', function (Blueprint $table) {
            // Sütun yoksa ekle (Hataların önüne geçmek için)
            if (!Schema::hasColumn('analysis_methods', 'procedure_pdf')) {
                $table->string('procedure_pdf')->nullable()->after('procedure');
            }
        });

        // 2. Metot - Cihaz Pivot Tablosu (Many-to-Many ilişkisi için)
        if (!Schema::hasTable('analysis_method_device')) {
            Schema::create('analysis_method_device', function (Blueprint $table) {
                $table->id();
                // cascade: Metot veya cihaz silindiğinde bu ilişkileri de siler
                $table->foreignId('analysis_method_id')->constrained()->onDelete('cascade');
                $table->foreignId('device_id')->constrained()->onDelete('cascade');
                $table->timestamps();
            });
        }

        // 3. Metot - Kimyasal Pivot Tablosu (Many-to-Many ilişkisi için)
        if (!Schema::hasTable('analysis_method_material')) {
            Schema::create('analysis_method_material', function (Blueprint $table) {
                $table->id();
                $table->foreignId('analysis_method_id')->constrained()->onDelete('cascade');
                $table->foreignId('material_id')->constrained()->onDelete('cascade');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Rollback (Geri alma) durumunda tabloları ve sütunu siler
        Schema::dropIfExists('analysis_method_material');
        Schema::dropIfExists('analysis_method_device');
        
        Schema::table('analysis_methods', function (Blueprint $table) {
            if (Schema::hasColumn('analysis_methods', 'procedure_pdf')) {
                $table->dropColumn('procedure_pdf');
            }
        });
    }
};