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
    // 1. Modüller Tablosu (Form Adları Burada Olacak)
    if (!Schema::hasTable('modules')) {
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Örn: Müşteri Yönetimi
            $table->string('module_key')->unique();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    // 2. Yetki Matrisi (Matrisin Her Bir Hücresi)
    if (!Schema::hasTable('role_permissions')) {
        Schema::create('role_permissions', function (Blueprint $table) {
            $table->id();
            // Mevcut roles tablosundaki id ile eşleşecek
            $table->unsignedBigInteger('role_id'); 
            $table->foreignId('module_id')->constrained()->onDelete('cascade');
            
            // Seviyeler (0: Yok, 1: Kendi, 2: Grup, 3: Tüm Kayıtlar)
            $table->tinyInteger('view_level')->default(0); 
            $table->boolean('can_create')->default(false);
            $table->tinyInteger('update_level')->default(0);
            $table->tinyInteger('delete_level')->default(0);
            $table->boolean('can_export')->default(false);
            
            $table->timestamps();
            
            // Mevcut roles tablosuyla ilişkilendirme
            $table->foreign('role_id')->references('id')->on('roles')->onDelete('cascade');
        });
    }
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
