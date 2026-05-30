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
    Schema::table('offer_items', function (Blueprint $table) {
        // İstenirse string yerine text de yapılabilir
        $table->string('source_name')->nullable()->after('scope_parameter_id'); 
    });
}

public function down()
{
    Schema::table('offer_items', function (Blueprint $table) {
        $table->dropColumn('source_name');
    });
}
};
