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
        Schema::create('customers', function (Blueprint $table) {
    $table->id();
    // MÜŞTERİ BİLGİLERİ
    $table->string('customer_code')->unique();
    $table->string('name'); 
    $table->string('official_title')->nullable(); // Ünvan
    $table->string('customer_type')->nullable();  // Gerçek / Tüzel
    $table->string('category')->nullable();
    $table->string('sector')->nullable();
    $table->string('source')->nullable();         // Kaynak
    $table->string('team')->nullable();           // Müşteri Ekibi
    $table->text('description')->nullable();      // Açıklama
    $table->boolean('is_active')->default(true);
    $table->string('follow_up_status')->nullable(); 
    $table->string('status')->default('active');// Takip Durumu

    // İLETİŞİM BİLGİLERİ
    $table->string('address_type')->nullable();   // Fatura / Sevk vb.
    $table->string('address1')->nullable();
    $table->string('address2')->nullable();
    $table->string('country')->default('Türkiye');
    $table->string('city')->nullable();
    $table->string('district')->nullable();
    $table->string('postal_code')->nullable();
    $table->string('phone1')->nullable();
    $table->string('phone2')->nullable();
    $table->string('fax')->nullable();
    $table->string('mobile')->nullable();
    $table->string('email')->nullable();
    $table->string('email2')->nullable();
    $table->string('website')->nullable();

    // FİNANS VE SOSYAL MEDYA
    $table->string('tax_office')->nullable();
    $table->string('tax_number')->nullable();
    $table->string('currency')->default('TL');
    $table->string('risk_status')->nullable();
    $table->decimal('discount_rate', 5, 2)->default(0);
    $table->decimal('balance', 15, 2)->default(0);
    $table->string('skype')->nullable();
    $table->string('linkedin')->nullable();
    $table->string('facebook')->nullable();
    $table->string('instagram')->nullable();
    $table->string('twitter')->nullable();

    $table->foreignId('created_by')->constrained('users');
     $table->softDeletes();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
