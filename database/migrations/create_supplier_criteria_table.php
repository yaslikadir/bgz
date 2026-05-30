<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('supplier_criteria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_class_id')->constrained()->onDelete('cascade');
            $table->integer('min_score'); // Örn: 0
            $table->integer('max_score'); // Örn: 60
            $table->string('status_label'); // Örn: RED / Uygunsuz
            $table->string('color_code')->default('danger'); // Renk
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('supplier_criteria');
    }
};