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
    Schema::create('inventories', function (Blueprint $table) {
        $table->id();
        $table->foreignId('material_id')->constrained('materials')->onDelete('cascade');
        $table->string('lot_number')->nullable(); // Parti No
        $table->decimal('quantity', 15, 2); // Miktar
        $table->date('expiration_date')->nullable(); // SKT
        $table->string('storage_location')->nullable(); // Raf No
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
