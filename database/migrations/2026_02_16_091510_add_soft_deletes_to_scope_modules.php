<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Parametreler tablosuna soft delete ekle
        Schema::table('scope_parameters', function (Blueprint $table) {
            $table->softDeletes(); // deleted_at sütunu ekler
        });

        // Tablo başlıkları tablosuna soft delete ekle
        Schema::table('scope_tables', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::table('scope_parameters', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('scope_tables', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};