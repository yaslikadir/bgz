<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('samples', function (Blueprint $table) {
            // Eğer status sütunu yoksa ekle
            if (!Schema::hasColumn('samples', 'status')) {
                // Varsayılan olarak 'Analiz Bekliyor' yapıyoruz ki mevcut kayıtlar listeye düşsün
                $table->string('status')->default('Analiz Bekliyor')->after('id')->index(); 
            }

            // Hata mesajındaki sorguda 'order by accepted_at' var, bu sütun yoksa hata verir.
            // Garanti olsun diye bunu da kontrol edip ekleyelim.
            if (!Schema::hasColumn('samples', 'accepted_at')) {
                $table->timestamp('accepted_at')->nullable()->after('status');
            }
        });
    }

    public function down()
    {
        Schema::table('samples', function (Blueprint $table) {
            $table->dropColumn(['status', 'accepted_at']);
        });
    }
};