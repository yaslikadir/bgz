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
    Schema::create('sub_parameters', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('scope_parameter_id'); // Ana Parametreye Bağlantı
        $table->string('code')->nullable(); // Kısa Ad (Örn: Cd, Pb, Cr)
        $table->string('name'); // Uzun Ad (Örn: Kadmiyum, Kurşun)
        $table->string('unit')->nullable(); // Alt parametreye özel birim (mg/L vb.)
        $table->string('limit_min')->nullable();
        $table->string('limit_max')->nullable();
        $table->timestamps();

        // Foreign Key
        $table->foreign('scope_parameter_id')->references('id')->on('scope_parameters')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_parameters');
    }
};
