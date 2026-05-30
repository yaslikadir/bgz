<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('supplier_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_class_id')->constrained()->onDelete('cascade');
            $table->text('question'); // Soru metni
            $table->integer('max_score'); // Puan değeri
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('supplier_questions');
    }
};