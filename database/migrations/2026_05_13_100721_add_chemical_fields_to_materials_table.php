<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('materials', function (Blueprint $table) {
            // Kimyasal Özel Alanları
            $table->string('manufacturer')->nullable()->after('name')->comment('Üretici Firma Adı');
            $table->string('lot_no')->nullable()->after('manufacturer')->comment('Katalog / Lot No');
            $table->string('storage_condition')->nullable()->after('lot_no')->comment('Saklama Koşulu');
            $table->string('shelf_no')->nullable()->after('storage_condition')->comment('Bulunduğu Raf No');
            $table->date('expiry_date')->nullable()->after('shelf_no')->comment('Son Kullanma Tarihi');
        });
    }

    public function down(): void
    {
        Schema::table('materials', function (Blueprint $table) {
            $table->dropColumn(['manufacturer', 'lot_no', 'storage_condition', 'shelf_no', 'expiry_date']);
        });
    }
};