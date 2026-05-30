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
        // 1. OFFERS TABLOSU KONTROLÜ
        if (!Schema::hasTable('offers')) {
            Schema::create('offers', function (Blueprint $table) {
                $table->id();
                $table->string('offer_no')->unique();
                $table->foreignId('customer_id')->constrained();
                $table->foreignId('contact_id')->nullable();
                $table->string('subject')->nullable();
                $table->date('offer_date');
                $table->date('valid_until')->nullable();
                $table->date('reminder_date')->nullable();
                $table->string('payment_method')->nullable();
                $table->string('status')->default('Onay Bekliyor');
                $table->text('address')->nullable();
                $table->string('address_type')->nullable();
                $table->text('description')->nullable();
                $table->integer('probability')->default(50);
                $table->string('consultant_name')->nullable();
                $table->foreignId('scope_type_id')->nullable();
                $table->decimal('total_amount', 10, 2)->default(0);
                // Eğer status yoksa onu da ekleyelim (Genelde tekliflerde olur)
            if (!Schema::hasColumn('offers', 'status')) {
                 $table->string('status')->default('pending'); // pending, approved, rejected
            }
                
                // Finansal Alanlar
                $table->decimal('subtotal', 15, 2)->default(0);
                $table->decimal('discount_total', 15, 2)->default(0);
                $table->decimal('tax_total', 15, 2)->default(0);
                $table->decimal('grand_total', 15, 2)->default(0);
                
                $table->foreignId('created_by')->constrained('users');
                $table->timestamps();
                $table->softDeletes();
            });
        }

        // 2. OFFER_ITEMS (Satırlar) TABLOSU KONTROLÜ
        // Dosyanızda bu tablonun adı farklıysa (örn: offer_details) onu yazın
        if (!Schema::hasTable('offer_items')) {
            Schema::create('offer_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('offer_id')->constrained()->onDelete('cascade');
                $table->unsignedBigInteger('scope_parameter_id');
                $table->decimal('quantity', 15, 2)->default(1);
                $table->decimal('unit_price', 15, 2)->default(0);
                $table->decimal('discount_rate', 5, 2)->default(0);
                $table->decimal('tax_rate', 5, 2)->default(20);
                $table->decimal('row_total', 15, 2)->default(0);
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offer_items');
        Schema::dropIfExists('offers');
    }
};