<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('filter_stocks', function (Blueprint $table) {
            $table->id();
            $table->string('filter_no')->unique();
            
            // İlk Tartım Verileri
            $table->string('nem_ilk')->nullable();
            $table->string('sicaklik_ilk')->nullable();
            $table->string('t1_ilk')->nullable();
            $table->string('t2_ilk')->nullable();
            $table->string('t3_ilk')->nullable();
            $table->string('ortalama_ilk')->nullable();

            // Kapsül İlk Tartım Verileri
            $table->string('nem_kapsul')->nullable();
            $table->string('sicaklik_kapsul')->nullable();
            $table->string('t1_kapsul')->nullable();
            $table->string('t2_kapsul')->nullable();
            $table->string('t3_kapsul')->nullable();
            $table->string('ortalama_kapsul')->nullable();

            $table->date('tartim_tarihi')->nullable();
            $table->string('tartimi_yapan')->nullable();
            $table->boolean('is_used')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('filter_stocks');
    }
};
