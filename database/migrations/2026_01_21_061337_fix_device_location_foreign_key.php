<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('devices', function (Blueprint $table) {
            // 1. Önce eski hatalı bağı (Constraint) kopar
            $table->dropForeign(['device_location_id']);
            
            // 2. Şimdi doğru tabloya (definitions) bağla
            $table->foreign('device_location_id')
                  ->references('id')
                  ->on('definitions')
                  ->nullOnDelete();
        });

        // 3. Artık ihtiyacımız olmayan eski tabloyu sil (Temizlik)
        Schema::dropIfExists('device_locations');
    }

    public function down(): void
    {
        // Geri alma senaryosu (Eskiye dönüş)
        Schema::create('device_locations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::table('devices', function (Blueprint $table) {
            $table->dropForeign(['device_location_id']);
            $table->foreign('device_location_id')
                  ->references('id')
                  ->on('device_locations')
                  ->nullOnDelete();
        });
    }
};