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
            if (!Schema::hasColumn('samples', 'completed_at')) {
                // 'accepted_at'den sonra ekleyelim ki düzenli dursun
                $table->timestamp('completed_at')->nullable()->after('accepted_at'); 
            }
            
            // Rapor dosyası yolu için de sütun yoksa ekleyelim (bunu da kullanıyoruz)
            if (!Schema::hasColumn('samples', 'report_file')) {
                $table->string('report_file')->nullable()->after('completed_at');
            }
        });
    }

    public function down()
    {
        Schema::table('samples', function (Blueprint $table) {
            $table->dropColumn(['completed_at', 'report_file']);
        });
    }
};