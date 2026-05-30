<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('sample_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sample_id');
            $table->unsignedBigInteger('user_id')->nullable()->comment('İşlemi yapan personel');
            
            $table->string('action_type')->comment('Örn: PREP_COMPLETE, TRANSFER, vs.');
            $table->string('from_location')->nullable()->comment('Nereden Çıktı?');
            $table->string('to_location')->nullable()->comment('Nereye Gitti?');
            
            $table->text('description')->nullable()->comment('İşlem detayı/notu');
            $table->timestamps();

            // İsteğe bağlı dış anahtar (Foreign Key) bağlantıları
            $table->foreign('sample_id')->references('id')->on('samples')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('sample_transactions');
    }
};