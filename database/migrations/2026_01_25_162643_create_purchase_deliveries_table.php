<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    // 1. TESLİMAT ÜST BİLGİLERİ (İrsaliye Bazlı)
    Schema::create('purchase_deliveries', function (Blueprint $table) {
        $table->id();
        $table->foreignId('purchase_order_id')->constrained()->onDelete('cascade');
        $table->string('delivery_note_no'); // İrsaliye No
        $table->date('delivery_date');      // Teslim Tarihi
        $table->text('notes')->nullable();  // Teslimat notu
        $table->foreignId('received_by')->constrained('users'); // Teslim Alan Personel
        $table->timestamps();
    });

    // 2. TESLİMAT KALEMLERİ (Hangi üründen kaç tane geldi?)
    Schema::create('purchase_delivery_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('purchase_delivery_id')->constrained()->onDelete('cascade');
        
        // Hangi teklif kalemiyle eşleşiyor? (Siparişin satırı)
        $table->foreignId('purchase_offer_item_id')->constrained(); 
        
        $table->decimal('quantity_received', 10, 2); // Gelen Miktar (Kapıdan giren)
        $table->decimal('quantity_accepted', 10, 2); // Kabul Edilen (QC'den geçen)
        $table->decimal('quantity_rejected', 10, 2)->default(0); // Reddedilen (İade)
        
        $table->string('rejection_reason')->nullable(); // Red Nedeni (Kırık, Yanlış Ürün vb.)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_deliveries');
    }
};
