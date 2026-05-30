<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('qms_document_versions', function (Blueprint $table) {
            // Versiyonun kendi durumu (Taslak mı, Onayda mı, Yayında mı?)
            // file_hash sütunundan sonraya ekleyelim
            $table->enum('status', ['Draft', 'InReview', 'Approved', 'Published', 'Obsolete'])
                  ->default('Draft')
                  ->after('file_hash');
        });
    }

    public function down(): void
    {
        Schema::table('qms_document_versions', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};