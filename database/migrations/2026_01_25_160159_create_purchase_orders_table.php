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
    // 1. ÖNCEKİ KALINTILARI TEMİZLE (Güvenli Mod)
    Schema::disableForeignKeyConstraints();
    Schema::dropIfExists('purchase_orders');
    Schema::enableForeignKeyConstraints();

    // 2. TABLOYU SIFIRDAN OLUŞTUR
    Schema::create('purchase_orders', function (Blueprint $table) {
        $table->id();
        
        // BAĞLANTILAR (Cascade ekledim ki talep silinirse sipariş de temizlensin)
        $table->foreignId('purchase_request_id')->constrained()->onDelete('cascade'); 
        $table->foreignId('purchase_offer_id')->constrained()->onDelete('cascade');   
        $table->foreignId('supplier_id')->constrained()->onDelete('cascade');         
        
        // SİPARİŞ BİLGİLERİ
        $table->string('order_no')->unique(); // Sipariş No (PO-20260125-01)
        $table->dateTime('ordered_at')->useCurrent(); // Sipariş Tarihi
        
        // OPERASYONEL BİLGİLER (Sonradan Dolacak)
        $table->string('delivery_note_no')->nullable(); // İrsaliye No
        $table->date('delivery_date')->nullable();      // Mal Kabul Tarihi
        
        $table->string('invoice_no')->nullable();       // Fatura No
        $table->date('invoice_date')->nullable();       // Fatura Tarihi
        $table->string('invoice_file')->nullable();     // Fatura Dosyası (PDF)
        
        // DURUM
        $table->enum('status', ['Ordered', 'GoodsReceived', 'Completed', 'Cancelled'])->default('Ordered');
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_orders');
    }
};
