<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('definitions', function (Blueprint $table) {
            $table->id();
            $table->string('type')->default('form_constant'); // Form Sabitleri vb.
            $table->string('group_key');                      // gender, blood_group
            $table->string('group_label');                    // Cinsiyet, Kan Grubu
            $table->string('label');                          // Erkek, A RH +
            $table->string('value');                          // male, a_positive
            $table->integer('sort_order')->default(0);        // Sıra No
            $table->string('color_code')->default('#ffffff'); // Renk
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('definitions');
    }
};