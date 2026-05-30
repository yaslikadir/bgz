<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('measurement_plans', function (Blueprint $table) {
        // Önce foreign key kısıtlamasını kaldır (Eğer varsa)
        // Genelde format: tablo_sütun_foreign şeklindedir
        $table->dropForeign(['user_id']); 
        
        // Sonra sütunu sil
        $table->dropColumn('user_id');
    });
}

public function down()
{
    Schema::table('measurement_plans', function (Blueprint $table) {
        $table->foreignId('user_id')->constrained('users');
    });
}
};
