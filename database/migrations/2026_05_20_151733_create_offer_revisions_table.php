<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('offer_revisions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('offer_id')->constrained('offers')->onDelete('cascade');
        $table->integer('revision_number');
        $table->text('revision_note')->nullable();
        $table->foreignId('user_id')->constrained('users'); // İşlemi yapan personel
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('offer_revisions');
}
};
