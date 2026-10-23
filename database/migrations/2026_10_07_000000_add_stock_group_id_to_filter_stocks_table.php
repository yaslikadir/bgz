<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('filter_stocks', function (Blueprint $table) {
            $table->string('stock_group_id', 36)->nullable()->index()->after('filter_no');
        });
    }

    public function down(): void
    {
        Schema::table('filter_stocks', function (Blueprint $table) {
            $table->dropIndex(['stock_group_id']);
            $table->dropColumn('stock_group_id');
        });
    }
};
