<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Bu metod, veritabanındaki tabloları tek tek kontrol eder.
     * Eğer 'deleted_at' sütunu zaten varsa hata vermez, yoksa ekler.
     */
    public function up(): void
    {
        // 1. Users Tablosu Kontrolü
        if (Schema::hasTable('users')) {
            if (!Schema::hasColumn('users', 'deleted_at')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->softDeletes();
                });
            }
        }

        if (Schema::hasTable('departments') && !Schema::hasColumn('departments', 'deleted_at')) {
    Schema::table('departments', function (Blueprint $table) {
        $table->softDeletes();
    });
}

        // 2. Activities Tablosu Kontrolü
        if (Schema::hasTable('activities')) {
            if (!Schema::hasColumn('activities', 'deleted_at')) {
                Schema::table('activities', function (Blueprint $table) {
                    $table->softDeletes();
                });
            }
        }

        // 3. Customers Tablosu Kontrolü
        if (Schema::hasTable('customers')) {
            if (!Schema::hasColumn('customers', 'deleted_at')) {
                Schema::table('customers', function (Blueprint $table) {
                    $table->softDeletes();
                });
            }
        }

        // 4. Contacts Tablosu Kontrolü
        if (Schema::hasTable('contacts')) {
            if (!Schema::hasColumn('contacts', 'deleted_at')) {
                Schema::table('contacts', function (Blueprint $table) {
                    $table->softDeletes();
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     * Geri alma (rollback) işleminde hataları önlemek için 
     * sadece sütun varsa silme komutu çalıştırılır.
     */
    public function down(): void
    {
        // Users Geri Al
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'deleted_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }

        // Activities Geri Al
        if (Schema::hasTable('activities') && Schema::hasColumn('activities', 'deleted_at')) {
            Schema::table('activities', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }

        // Customers Geri Al
        if (Schema::hasTable('customers') && Schema::hasColumn('customers', 'deleted_at')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }

        // Contacts Geri Al
        if (Schema::hasTable('contacts') && Schema::hasColumn('contacts', 'deleted_at')) {
            Schema::table('contacts', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
    }
};