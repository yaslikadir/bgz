<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('suppliers', function (Blueprint $table) {
            
            // 1. HATA VEREN SÜTUN (Contact Person)
            if (!Schema::hasColumn('suppliers', 'contact_person')) {
                $table->string('contact_person')->nullable();
            }

            // 2. ISO İLE İLGİLİ DİĞER SÜTUNLAR (Muhtemelen dosyanda bunlar vardı)
            // Hepsini kontrol ederek ekliyoruz ki çakışma olmasın.
            
            if (!Schema::hasColumn('suppliers', 'iso_certified')) {
                $table->boolean('iso_certified')->default(false);
            }

            if (!Schema::hasColumn('suppliers', 'iso_certificate_date')) {
                $table->date('iso_certificate_date')->nullable();
            }
            
            if (!Schema::hasColumn('suppliers', 'iso_certificate_expiry')) {
                $table->date('iso_certificate_expiry')->nullable();
            }

            if (!Schema::hasColumn('suppliers', 'supplier_category')) {
                 $table->string('supplier_category')->nullable(); // Kritik, Onaylı vs.
            }
            
            if (!Schema::hasColumn('suppliers', 'last_audit_date')) {
                 $table->date('last_audit_date')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('suppliers', function (Blueprint $table) {
            // Geri alırken sütunları sil (Hata vermemesi için kontrol edilebilir ama down çok kritik değil)
            $columns = ['contact_person', 'iso_certified', 'iso_certificate_date', 'iso_certificate_expiry', 'supplier_category', 'last_audit_date'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('suppliers', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};