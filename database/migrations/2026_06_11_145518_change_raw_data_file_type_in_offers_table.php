<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('offers', function (Blueprint $table) {
            // Sütun tipini TEXT olarak değiştirir
            $table->text('raw_data_file')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('offers', function (Blueprint $table) {
            // Geri alınırsa tekrar VARCHAR(255) yapar
            $table->string('raw_data_file', 255)->nullable()->change();
        });
    }
};