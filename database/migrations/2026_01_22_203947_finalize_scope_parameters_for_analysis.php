<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('scope_parameters', function (Blueprint $table) {
            // Eğer daha önce 'tat' eklediysek onu kaldırıp yeni yapıya geçelim
            if (Schema::hasColumn('scope_parameters', 'tat')) {
                $table->dropColumn('tat');
            }

            // 1. Süre ve Birim (Zamanlama)
            if (!Schema::hasColumn('scope_parameters', 'analysis_duration')) {
                $table->integer('analysis_duration')->default(3)->after('limit_max'); 
            }
            if (!Schema::hasColumn('scope_parameters', 'duration_unit')) {
                $table->enum('duration_unit', ['Saat', 'Gün', 'Hafta'])->default('Gün')->after('analysis_duration');
            }

            // 2. Aciliyet (Önceliklendirme)
            if (!Schema::hasColumn('scope_parameters', 'can_be_urgent')) {
                $table->boolean('can_be_urgent')->default(false)->after('duration_unit');
            }

            // 3. Eksik kalanlar varsa tamamla
            if (!Schema::hasColumn('scope_parameters', 'unit')) $table->string('unit')->nullable()->after('name');
            if (!Schema::hasColumn('scope_parameters', 'standard_ref')) $table->string('standard_ref')->nullable()->after('unit');
            if (!Schema::hasColumn('scope_parameters', 'limit_min')) $table->string('limit_min')->nullable()->after('standard_ref');
            if (!Schema::hasColumn('scope_parameters', 'limit_max')) $table->string('limit_max')->nullable()->after('limit_min');
            if (!Schema::hasColumn('scope_parameters', 'is_accredited')) $table->boolean('is_accredited')->default(false)->after('can_be_urgent');
        });
    }

    public function down()
    {
        // Geri alma işlemi gerekirse manuel yapılır, veri kaybı olmaması için boş bırakıyorum.
    }
};