<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('offers', function (Blueprint $table) {
        $table->integer('revision_number')->default(0)->after('offer_no');
        $table->string('revision_note')->nullable()->after('description');
    });
}

public function down()
{
    Schema::table('offers', function (Blueprint $table) {
        $table->dropColumn(['revision_number', 'revision_note']);
    });
}
};
