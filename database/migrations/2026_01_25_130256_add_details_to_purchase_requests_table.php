<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up() {
    Schema::table('purchase_requests', function (Blueprint $table) {
        $table->foreignId('approver_id')->nullable()->constrained('users'); // Onaylayacak Kişi
        $table->date('requested_by_date')->nullable(); // Termin Tarihi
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
