<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // KONTROL: Eğer 'suppliers' tablosu YOKSA oluştur.
        if (!Schema::hasTable('suppliers')) {
            Schema::create('suppliers', function (Blueprint $table) {
                $table->id();
                $table->string('company_name');
                $table->string('tax_no')->nullable();
                $table->string('email');
                $table->string('phone');
                $table->text('address')->nullable();
                $table->json('product_categories')->nullable(); // Hangi ürünleri satıyor?
                $table->integer('performance_score')->default(100); // Performans puanı
                $table->boolean('is_approved')->default(true); // Onaylı mı?
                $table->timestamps();
                $table->softDeletes(); // Silinenleri geri getirebilmek için (Opsiyonel ama önerilir)
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('suppliers');
    }
};