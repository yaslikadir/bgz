<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('samples', function (Blueprint $table) {
        $table->unsignedBigInteger('lab_accepted_by')->nullable()->after('acceptor_id');
        $table->timestamp('lab_accepted_at')->nullable()->after('lab_accepted_by');
        $table->text('lab_acceptance_note')->nullable()->after('lab_accepted_at');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('samples', function (Blueprint $table) {
            //
        });
    }
};
