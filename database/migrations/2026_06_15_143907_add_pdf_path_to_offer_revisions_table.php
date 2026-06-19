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
    Schema::table('offer_revisions', function (Blueprint $table) {
        $table->string('pdf_path')->nullable()->after('revision_note');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('offer_revisions', function (Blueprint $table) {
            //
        });
    }
};
