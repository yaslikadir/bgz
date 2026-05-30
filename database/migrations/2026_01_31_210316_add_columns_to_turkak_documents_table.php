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
    Schema::table('turkak_documents', function (Blueprint $table) {
        $table->string('title')->nullable()->after('file_name');
        $table->text('description')->nullable()->after('title');
        $table->bigInteger('file_size')->nullable()->after('file_type');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('turkak_documents', function (Blueprint $table) {
            //
        });
    }
};
