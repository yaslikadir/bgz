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
        Schema::table('devices', function (Blueprint $table) {
            // 'is_active' sütununu 'name' sütunundan sonra ekle (varsayılan: true)
            if (!Schema::hasColumn('devices', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('id'); // 'id' veya varsa 'name'den sonra
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('devices', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
    }
};