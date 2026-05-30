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
    Schema::create('training_evaluations', function (Blueprint $table) {
        $table->id();
        // Hangi kayıt için yapıldı? (İçinde zaten user_id ve training_id var)
        $table->foreignId('training_record_id')->constrained('training_records')->onDelete('cascade');
        
        $table->tinyInteger('rating'); // 1 ile 5 arası puan
        $table->text('comment')->nullable(); // Görüş ve öneriler
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('training_evaluations');
    }
};
