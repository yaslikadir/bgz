<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('analysis_results', 'calculation_data')) {
            Schema::table('analysis_results', function (Blueprint $table) {
                $table->json('calculation_data')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('analysis_results', 'calculation_data')) {
            Schema::table('analysis_results', function (Blueprint $table) {
                $table->dropColumn('calculation_data');
            });
        }
    }
};
