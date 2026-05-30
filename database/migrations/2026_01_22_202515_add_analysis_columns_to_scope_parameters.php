<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('scope_parameters', function (Blueprint $table) {
            
            // 1. Birim (Unit)
            if (!Schema::hasColumn('scope_parameters', 'unit')) {
                $table->string('unit')->nullable()->after('name');
            }

            // 2. Standart Referans
            if (!Schema::hasColumn('scope_parameters', 'standard_ref')) {
                $table->string('standard_ref')->nullable()->after('name'); // unit varsa ondan sonraya alır, yoksa name'den sonra
            }

            // 3. Alt Limit
            if (!Schema::hasColumn('scope_parameters', 'limit_min')) {
                $table->string('limit_min')->nullable()->after('name');
            }

            // 4. Üst Limit
            if (!Schema::hasColumn('scope_parameters', 'limit_max')) {
                $table->string('limit_max')->nullable()->after('name');
            }

            // 5. Süre (TAT)
            if (!Schema::hasColumn('scope_parameters', 'tat')) {
                $table->integer('tat')->default(3)->after('name');
            }

            // 6. Akreditasyon
            if (!Schema::hasColumn('scope_parameters', 'is_accredited')) {
                $table->boolean('is_accredited')->default(false)->after('name');
            }
        });
    }

    public function down()
    {
        Schema::table('scope_parameters', function (Blueprint $table) {
            // Silerken de kontrol etmekte fayda var (Hata almamak için)
            $columns = ['unit', 'standard_ref', 'limit_min', 'limit_max', 'tat', 'is_accredited'];
            foreach ($columns as $col) {
                if (Schema::hasColumn('scope_parameters', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};