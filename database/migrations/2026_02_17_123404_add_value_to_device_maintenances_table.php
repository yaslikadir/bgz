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
        Schema::table('device_maintenances', function (Blueprint $table) {
            // İşlem tipinden sonra gelmesi için after('type') dedik
            $table->string('value')->nullable()->after('type')->comment('Sadece doğrulama işleminde girilen ölçüm değeri');
        });
    }
    
    public function down()
    {
        Schema::table('device_maintenances', function (Blueprint $table) {
            $table->dropColumn('value');
        });
    }
};
