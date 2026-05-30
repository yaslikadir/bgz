<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('customer_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_no')->unique(); // Talep No (TLP-2026-001)
            $table->unsignedBigInteger('customer_id'); // Müşteri
            $table->unsignedBigInteger('contact_id')->nullable(); // Kontak
            
            $table->dateTime('request_date'); // Talep Tarihi
            
            // Dropdown Alanları (Görsele göre)
            $table->string('request_type'); // Talep Tipi (İç İzleme, Kapsam Dışı...)
            $table->string('request_status')->default('Beklemede'); // Durum
            $table->string('request_source'); // Geliş Şekli (Mail, Telefon...)
            
            $table->text('description')->nullable(); // Talep Notu
            
            // İzlenebilirlik
            $table->unsignedBigInteger('converted_offer_id')->nullable(); // Teklife dönüştüyse ID'si
            $table->unsignedBigInteger('created_by'); // Oluşturan Personel
            $table->timestamps();
            $table->softDeletes();

            // İlişkiler
            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users');
        });
    }

    public function down()
    {
        Schema::dropIfExists('customer_requests');
    }
};