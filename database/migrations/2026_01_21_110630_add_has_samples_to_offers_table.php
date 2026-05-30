<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('offers', function (Blueprint $table) {
        // Varsayılan 0 (Hayır), Numuneler oluşturulunca 1 (Evet) olacak
        $table->boolean('has_samples')->default(false)->after('status');
    });
}

public function down()
{
    Schema::table('offers', function (Blueprint $table) {
        $table->dropColumn('has_samples');
    });
}
};
