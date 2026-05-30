<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // HATA ÇÖZÜMÜ: Tablo adı 'capas' değil 'qms_capas' olmalı.
        $tableName = 'qms_capas';

        if (Schema::hasTable($tableName)) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                
                // Eğer feedback_id sütunu henüz yoksa ekle
                if (!Schema::hasColumn($tableName, 'feedback_id')) {
                    // audit_finding_id sütunu varsa onun arkasına ekle, yoksa sona ekle
                    if (Schema::hasColumn($tableName, 'audit_finding_id')) {
                        $table->unsignedBigInteger('feedback_id')->nullable()->after('audit_finding_id');
                    } else {
                        $table->unsignedBigInteger('feedback_id')->nullable();
                    }
                }
            });
        }
    }

    public function down()
    {
        $tableName = 'qms_capas';
        if (Schema::hasTable($tableName)) {
            Schema::table($tableName, function (Blueprint $table) {
                if (Schema::hasColumn('qms_capas', 'feedback_id')) {
                    $table->dropColumn('feedback_id');
                }
            });
        }
    }
};