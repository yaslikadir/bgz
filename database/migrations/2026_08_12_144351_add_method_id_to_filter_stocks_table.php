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
        Schema::table('filter_stocks', function (Blueprint $table) {
            // method_id sütununu filter_no'dan hemen sonraya ekliyoruz
            $table->unsignedBigInteger('method_id')->nullable()->after('filter_no');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('filter_stocks', function (Blueprint $table) {
            //
        });
    }
};
