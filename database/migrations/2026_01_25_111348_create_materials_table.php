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
    Schema::create('materials', function (Blueprint $table) {
        $table->id();
        $table->foreignId('category_id')->constrained('inventory_categories');
        $table->string('name'); // Kimyasal Adı
        $table->string('formula')->nullable(); // Formül
        $table->string('cas_no')->nullable(); // CAS No
        $table->string('sku')->unique(); // Barkod/Stok Kodu
        $table->string('unit'); // gr, ml, adet
        $table->decimal('min_stock', 15, 2)->default(0);
        $table->string('msds_file')->nullable(); // MSDS dosya yolu
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
