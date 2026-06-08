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
    Schema::table('analysis_results', function (Blueprint $table) {
        $table->text('result_value')->nullable()->change();
    });
}

public function down()
{
    Schema::table('analysis_results', function (Blueprint $table) {
        $table->string('result_value', 255)->nullable()->change();
    });
}
};
