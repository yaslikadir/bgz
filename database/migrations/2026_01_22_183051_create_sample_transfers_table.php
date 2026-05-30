<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('sample_transfers')) {
            Schema::create('sample_transfers', function (Blueprint $table) {
                $table->id();
                
                // HATA ÇÖZÜMÜ: 'constrained' kaldırıldı, sadece ID tutacak şekilde ayarlandı.
                // Bu sayede storage_locations tablosu sonra oluşturulsa bile patlamaz.
                $table->unsignedBigInteger('sample_id')->nullable(); 
                $table->unsignedBigInteger('from_location_id')->nullable();
                $table->unsignedBigInteger('to_location_id')->nullable();
                
                $table->unsignedBigInteger('transferred_by')->nullable(); // Transferi yapan personel
                $table->string('status')->default('Completed'); // Completed, Pending
                $table->text('notes')->nullable();
                
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('sample_transfers');
    }
};