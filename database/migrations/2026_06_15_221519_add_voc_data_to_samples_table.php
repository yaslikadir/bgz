<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('samples', function (Blueprint $table) {
        $table->longText('voc_table_data')->nullable()->after('status');
    });
}

public function down()
{
    Schema::table('samples', function (Blueprint $table) {
        $table->dropColumn('voc_table_data');
    });
}
};
