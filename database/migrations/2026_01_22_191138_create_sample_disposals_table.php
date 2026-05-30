<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('sample_disposals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sample_id')->constrained('samples')->onDelete('cascade');
            
            // Talep Eden (Analist veya Depo Sorumlusu)
            $table->foreignId('requested_by')->constrained('users');
            
            // Onaylayan (Laboratuvar Müdürü / Kalite Yöneticisi)
            $table->foreignId('approved_by')->nullable()->constrained('users');
            
            // İmha Eden (İşlemi Yapan)
            $table->foreignId('disposed_by')->nullable()->constrained('users');

            // Süreç Bilgileri
            $table->string('disposal_method')->nullable(); // Yakma, Tıbbi Atık, Kanalizasyon vb.
            $table->string('disposal_reason'); // Süre Sonu, Analiz Bitti, Müşteri Talebi
            $table->text('waste_code')->nullable(); // Atık Kodu (Yasal Mevzuat için)
            
            $table->dateTime('request_date')->useCurrent();
            $table->dateTime('approval_date')->nullable();
            $table->dateTime('disposal_date')->nullable();
            
            $table->string('status')->default('Pending'); // Pending (Onay Bekliyor), Approved (Onaylandı), Completed (İmha Edildi)
            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('sample_disposals');
    }
};