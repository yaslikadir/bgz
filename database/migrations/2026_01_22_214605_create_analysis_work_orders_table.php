<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('analysis_work_orders', function (Blueprint $table) {
            $table->id();
            
            // Hangi Numune?
            $table->foreignId('sample_id')->constrained('samples')->onDelete('cascade');
            
            // Hangi Parametre? (ScopeParameter tablosundan)
            $table->foreignId('scope_parameter_id')->constrained('scope_parameters');
            
            // Hangi Metotla Yapılacak? (Otomatik gelebilir veya seçilebilir)
            $table->foreignId('analysis_method_id')->nullable()->constrained('analysis_methods');
            
            // Kime Atandı? (Analist)
            $table->foreignId('analyst_id')->nullable()->constrained('users');
            
            // Atamayı Kim Yaptı? (Laboratuvar Müdürü)
            $table->foreignId('assigned_by')->nullable()->constrained('users');
            
            // Durum Yönetimi
            $table->enum('status', ['Pending', 'Assigned', 'In_Progress', 'Completed', 'Review', 'Approved'])->default('Pending');
            
            // Zamanlama
            $table->date('target_date')->nullable(); // Termin Tarihi
            $table->dateTime('started_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            
            $table->text('analyst_notes')->nullable(); // Analistin notu

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('analysis_work_orders');
    }
};