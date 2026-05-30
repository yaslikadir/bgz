<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('analysis_methods', function (Blueprint $table) {
        // Metot Adı'ndan sonra Teknik alanı (ICP-MS, Titrimetrik, Gravimetrik vb.)
        $table->string('technique')->nullable()->after('name'); 
    });
}

public function down()
{
    Schema::table('analysis_methods', function (Blueprint $table) {
        $table->dropColumn('technique');
    });
}
};
