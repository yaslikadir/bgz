<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('samples', function (Blueprint $table) {
            // Eğer sütun yoksa ekle (Güvenlik kontrolü)
            if (!Schema::hasColumn('samples', 'global_status')) {
                $table->string('global_status')->nullable()->after('status')->comment('Numunenin genel laboratuvar sürecindeki durumu');
            }
        });
    }

    public function down()
    {
        Schema::table('samples', function (Blueprint $table) {
            if (Schema::hasColumn('samples', 'global_status')) {
                $table->dropColumn('global_status');
            }
        });
    }
};