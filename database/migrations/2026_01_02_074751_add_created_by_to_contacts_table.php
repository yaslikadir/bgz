<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('contacts', function (Blueprint $table) {
        // Eğer sütun zaten yoksa ekle (Güvenli yöntem)
        if (!Schema::hasColumn('contacts', 'created_by')) {
            $table->foreignId('created_by')
                  ->nullable()
                  ->after('is_active') // Genelde en sona veya duruma göre eklenir
                  ->constrained('users')
                  ->onDelete('set null');
        }
    });
}

public function down()
{
    Schema::table('contacts', function (Blueprint $table) {
        $table->dropForeign(['created_by']);
        $table->dropColumn('created_by');
    });
}
};
