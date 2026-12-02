<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('sample_preparations', 'preparation_date')) {
            Schema::table('sample_preparations', function (Blueprint $table) {
                $table->dateTime('preparation_date')->nullable()->after('completed_at');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('sample_preparations', 'preparation_date')) {
            Schema::table('sample_preparations', function (Blueprint $table) {
                $table->dropColumn('preparation_date');
            });
        }
    }
};
