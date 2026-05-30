<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title');          // Duyuru Başlığı
            $table->string('link')->unique(); // Link (Tekrarı önlemek için Unique)
            $table->string('date_text')->nullable(); // Sitedeki tarih (Örn: 22 Ocak 2026)
            $table->string('source')->default('CSB'); // Kaynak
            $table->boolean('is_read')->default(false); // Okundu mu?
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('announcements');
    }
};