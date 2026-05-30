<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('announcements', function (Blueprint $table) {
        // Tarih ve saat tutacak yeni sütun
        $table->dateTime('published_at')->nullable()->after('date_text');
    });
}

public function down()
{
    Schema::table('announcements', function (Blueprint $table) {
        $table->dropColumn('published_at');
    });
}
};
