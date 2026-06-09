<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{public function up()
{
    Schema::table('stock_movements', function (Blueprint $table) {
        // user_id sütunundan sonra description sütununu ekliyoruz (boş bırakılabilir yapıyoruz)
        $table->text('description')->nullable()->after('user_id'); 
    });
}

public function down()
{
    Schema::table('stock_movements', function (Blueprint $table) {
        $table->dropColumn('description');
    });
}
};
