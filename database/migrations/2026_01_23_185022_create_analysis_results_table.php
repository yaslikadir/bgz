<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('analysis_results', function (Blueprint $table) {
            $table->id();
            
            // Hangi İş Emrinin Sonucu?
            $table->foreignId('analysis_work_order_id')->constrained('analysis_work_orders')->onDelete('cascade');
            
            // Analiz Değerleri
            $table->string('result_value'); // Örn: 7.45 (String yapıyoruz çünkü "<0.1" gibi değerler olabilir)
            $table->string('result_unit')->nullable(); // mg/L (O günkü birim)
            $table->string('uncertainty')->nullable(); // Ölçüm Belirsizliği (+/- 0.2)
            
            // Değerlendirme Kriterleri (Snapshot - O anki limitler)
            $table->string('applied_limit_min')->nullable();
            $table->string('applied_limit_max')->nullable();
            
            // Sonuç Durumu
            $table->enum('conformance', ['Uygun', 'Uygun Değil', 'Bilgi Amaçlı'])->default('Bilgi Amaçlı');
            
            $table->text('raw_data')->nullable(); // Ham veri veya hesaplama notları
            $table->foreignId('recorded_by')->constrained('users'); // Kaydeden (Analist)
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('analysis_results');
    }
};