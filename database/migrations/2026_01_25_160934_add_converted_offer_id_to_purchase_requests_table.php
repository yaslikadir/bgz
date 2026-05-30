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
        Schema::table('purchase_requests', function (Blueprint $table) {
            // Hangi teklifin kazandığını tutacak sütun (Boş olabilir)
            // 'status' sütunundan sonraya ekliyoruz
            $table->foreignId('converted_offer_id')
                  ->nullable()
                  ->after('status')
                  ->constrained('purchase_offers')
                  ->onDelete('set null'); // Teklif silinirse burası null olsun, talep silinmesin
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_requests', function (Blueprint $table) {
            $table->dropForeign(['converted_offer_id']);
            $table->dropColumn('converted_offer_id');
        });
    }
};