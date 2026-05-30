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
        // ACTIVITIES Tablosu İçin Kontrol
        if (Schema::hasTable('activities')) {
            Schema::table('activities', function (Blueprint $table) {
                // Eğer deleted_at sütunu YOKSA ekle
                if (!Schema::hasColumn('activities', 'deleted_at')) {
                    $table->softDeletes();
                }
            });
        }

        // USERS Tablosu İçin Kontrol (Dosya isminde users da geçiyor diye ekliyorum)
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                // Eğer deleted_at sütunu YOKSA ekle
                if (!Schema::hasColumn('users', 'deleted_at')) {
                    $table->softDeletes();
                }
            });
        }
    }
};
