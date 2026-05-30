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
    // 1. Teklif Ana Tablosu
    Schema::create('offers', function (Blueprint $table) {
        $table->id();
        $table->string('offer_no')->unique(); // TK-2026-0001 formatı
        $table->foreignId('customer_id')->constrained();
        $table->foreignId('contact_id')->nullable()->constrained();
        $table->string('subject')->nullable(); // Teklif Kapsamı
        $table->date('offer_date');
        $table->date('valid_until')->nullable(); // Geçerlilik Tarihi
        $table->date('reminder_date')->nullable(); // Hatırlatma Tarihi
        $table->string('payment_method')->nullable(); // Ödeme Şekli
        $table->string('status')->default('Onay Bekliyor'); // Teklif Onayı
        
        // Diğer Bilgiler ve Danışman Alanları
        $table->string('address_type')->nullable();
        $table->text('description')->nullable();
        $table->integer('probability')->default(50); // Gerçekleşme ihtimali %
        $table->string('consultant_name')->nullable();
        $table->foreignId('scope_type_id')->nullable()->constrained(); // Kapsam Tipi (AR-GE vb.)
        
        // Finansal Özet Alanları
        $table->decimal('subtotal', 15, 2)->default(0);
        $table->decimal('discount_total', 15, 2)->default(0);
        $table->decimal('tax_total', 15, 2)->default(0);
        $table->decimal('grand_total', 15, 2)->default(0);
        
        $table->foreignId('created_by')->constrained('users');
        $table->timestamps();
        $table->softDeletes();
    });

    // 2. Teklif Satırları (Parametreler)
    Schema::create('offer_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('offer_id')->constrained()->onDelete('cascade');
        $table->foreignId('scope_parameter_id')->constrained();
        $table->decimal('quantity', 15, 2)->default(1);
        $table->decimal('unit_price', 15, 2)->default(0);
        $table->decimal('discount_rate', 5, 2)->default(0); // Yüzde iskonto
        $table->decimal('tax_rate', 5, 2)->default(20); // KDV %
        $table->decimal('row_total', 15, 2)->default(0);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scope_table_parameter');
    }
};
