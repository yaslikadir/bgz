<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('purchase_requests', function (Blueprint $table) {
        $table->text('approval_note')->nullable(); // Onay/Red Açıklaması
        $table->dateTime('responded_at')->nullable(); // İşlem Tarihi
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_requests', function (Blueprint $table) {
            //
        });
    }
};
