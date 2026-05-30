<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('device_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('device_id')->constrained()->cascadeOnDelete();
            $table->string('action_type'); // Arıza, Taşıma, Kullanım, Temizlik
            $table->text('description');
            $table->foreignId('user_id')->constrained(); // Kaydı Giren
            $table->timestamp('action_date')->useCurrent();
            $table->string('status')->default('Açık'); // Açık, Çözüldü, Beklemede
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('device_actions');
    }
};
