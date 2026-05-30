<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('measurement_plan_user', function (Blueprint $table) {
            $table->id();
            // Plan silinirse ara tablodaki kayıt da silinsin (cascade)
            $table->foreignId('measurement_plan_id')->constrained('measurement_plans')->onDelete('cascade');
            // Kullanıcı silinirse ara tablodaki kayıt da silinsin
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('measurement_plan_user');
    }
};