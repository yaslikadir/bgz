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
        Schema::table('sample_preparations', function (Blueprint $table) {
            // observations sütunundan hemen sonra gelmesi düzen açısından iyidir
            $table->text('secret_note')->nullable()->after('observations');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sample_preparations', function (Blueprint $table) {
            // Rollback (geri alma) durumunda sütunu sil
            $table->dropColumn('secret_note');
        });
    }
};