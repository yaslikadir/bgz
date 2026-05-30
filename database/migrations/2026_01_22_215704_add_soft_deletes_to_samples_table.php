<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('samples', function (Blueprint $table) {
            // Eğer sütun yoksa ekle
            if (!Schema::hasColumn('samples', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    public function down()
    {
        Schema::table('samples', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};