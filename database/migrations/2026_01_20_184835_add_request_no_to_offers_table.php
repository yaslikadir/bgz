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
        Schema::table('offers', function (Blueprint $table) {
            // Eğer sütun yoksa ekle (offer_no'dan sonra dursun)
            if (!Schema::hasColumn('offers', 'request_no')) {
                $table->string('request_no')->nullable()->after('offer_no')->comment('Bağlı olduğu talep numarası');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('offers', function (Blueprint $table) {
            $table->dropColumn('request_no');
        });
    }
};