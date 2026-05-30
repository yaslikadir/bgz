<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Lokasyon Tablosu Yoksa Oluştur
        if (!Schema::hasTable('device_locations')) {
            Schema::create('device_locations', function (Blueprint $table) {
                $table->id();
                $table->string('name')->unique();
                $table->timestamps();
            });
        }

        // 2. Devices Tablosu Zaten Varsa Sadece Yeni Sütunları Ekle
        if (Schema::hasTable('devices')) {
            Schema::table('devices', function (Blueprint $table) {
                
                // Location alanı varsa sil (Eski string yapı)
                if (Schema::hasColumn('devices', 'location')) {
                    // Veri kaybı olmaması için önce string location verilerini bir yere kaydedebilirsin ama
                    // sıfırdan yapıyorsak direkt siliyoruz.
                    // $table->dropColumn('location'); // Hata verirse bunu elle manuel silebilirsin veya yoruma al
                }

                // device_location_id yoksa ekle
                if (!Schema::hasColumn('devices', 'device_location_id')) {
                    $table->foreignId('device_location_id')->nullable()->after('inventory_no')->constrained('device_locations')->nullOnDelete();
                }

                // measurement_scope yoksa ekle
                if (!Schema::hasColumn('devices', 'measurement_scope')) {
                    $table->text('measurement_scope')->nullable()->after('technical_specs');
                }

                // verification_period_days yoksa ekle
                if (!Schema::hasColumn('devices', 'verification_period_days')) {
                    $table->integer('verification_period_days')->nullable()->after('calibration_period_days');
                }

                // last_verification_date yoksa ekle
                if (!Schema::hasColumn('devices', 'last_verification_date')) {
                    $table->date('last_verification_date')->nullable()->after('next_calibration_date');
                }

                // next_verification_date yoksa ekle
                if (!Schema::hasColumn('devices', 'next_verification_date')) {
                    $table->date('next_verification_date')->nullable()->after('last_verification_date');
                }
            });
        }
    }

    public function down(): void
    {
        // Geri alma işlemi
        Schema::table('devices', function (Blueprint $table) {
            $table->dropForeign(['device_location_id']);
            $table->dropColumn(['device_location_id', 'measurement_scope', 'verification_period_days', 'last_verification_date', 'next_verification_date']);
            // $table->string('location')->nullable(); // Geri eklemek istersen açabilirsin
        });
        Schema::dropIfExists('device_locations');
    }
};