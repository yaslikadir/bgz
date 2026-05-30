<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('risk_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('risk_id')->constrained('risks')->onDelete('cascade');
            
            $table->text('action_description'); // Yapılacak iş / Önlem
            $table->enum('type', ['Preventive', 'Corrective', 'Improvement']); // Önleyici, Düzeltici, İyileştirme
            
            $table->foreignId('assigned_to')->constrained('users'); // Görevi yapacak kişi
            $table->date('due_date')->nullable(); // Termin tarihi
            $table->dateTime('completed_at')->nullable(); // Tamamlanma tarihi
            
            $table->text('result_notes')->nullable(); // Sonuç değerlendirmesi (Madde 3 - Sonuç Değerlendirme)
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('risk_actions');
    }
};