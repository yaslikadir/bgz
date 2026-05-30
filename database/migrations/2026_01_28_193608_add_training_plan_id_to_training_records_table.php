<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('training_records', function (Blueprint $table) {
        // Eğer tablo boşsa direkt ekle, doluysa nullable yap
        $table->foreignId('training_plan_id')->nullable()->after('user_id')->constrained('training_plans')->onDelete('cascade');
    });
}

public function down()
{
    Schema::table('training_records', function (Blueprint $table) {
        $table->dropForeign(['training_plan_id']);
        $table->dropColumn('training_plan_id');
    });
}
};
