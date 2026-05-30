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
    Schema::create('risk_histories', function (Blueprint $table) {
        $table->id();
        $table->foreignId('risk_id')->constrained()->onDelete('cascade');
        $table->foreignId('user_id')->nullable()->constrained(); // Değişikliği yapan
        $table->string('action'); // 'created', 'updated', 'status_change'
        $table->json('changes')->nullable(); // Ne değişti? (Eski -> Yeni)
        $table->text('comment')->nullable(); // Değişiklik gerekçesi (Opsiyonel)
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('risk_histories');
    }
};
