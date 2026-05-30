<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
 public function up()
{
    Schema::disableForeignKeyConstraints();
    Schema::dropIfExists('purchase_offer_items'); 
    Schema::dropIfExists('purchase_offers'); 

    Schema::create('purchase_offers', function (Blueprint $table) {
        $table->id();
        $table->foreignId('purchase_request_id')->constrained()->onDelete('cascade');
        $table->foreignId('supplier_id')->constrained()->onDelete('cascade');
        
        // --- DEĞİŞİKLİK BURADA ---
        $table->string('offer_no'); // BİZİM KOD: REQ-2026...-01 (Otomatik)
        $table->string('supplier_offer_ref')->nullable(); // TEDARİKÇİ KODU: Q-9988 (Elle)
        // -------------------------

        $table->date('offer_date');
        $table->date('valid_until')->nullable();
        $table->string('currency')->default('TL');
        $table->decimal('exchange_rate', 10, 4)->default(1);
        
        $table->decimal('sub_total', 15, 2)->default(0);
        $table->decimal('tax_total', 15, 2)->default(0);
        $table->decimal('grand_total', 15, 2)->default(0);
        
        $table->enum('status', ['Pending', 'Won', 'Lost'])->default('Pending');
        $table->text('notes')->nullable();
        $table->timestamps();
    });

    // ... items tablosu aynı kalacak ...
    Schema::create('purchase_offer_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('purchase_offer_id')->constrained()->onDelete('cascade');
        $table->foreignId('purchase_request_item_id')->constrained()->onDelete('cascade'); 
        $table->decimal('quantity', 10, 2); 
        $table->decimal('unit_price', 15, 2); 
        $table->decimal('tax_rate', 5, 2)->default(20); 
        $table->decimal('net_total', 15, 2); 
        $table->text('description')->nullable(); 
        $table->timestamps();
    });

    Schema::enableForeignKeyConstraints();
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_offers');
    }
};
