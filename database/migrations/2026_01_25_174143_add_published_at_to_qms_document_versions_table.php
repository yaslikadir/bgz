<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('qms_document_versions', function (Blueprint $table) {
        // Yayınlanma tarihi (nullable olmalı çünkü taslakken boştur)
        $table->timestamp('published_at')->nullable()->after('valid_until');
    });
}

public function down()
{
    Schema::table('qms_document_versions', function (Blueprint $table) {
        $table->dropColumn('published_at');
    });
}
};
