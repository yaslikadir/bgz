<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Eski DATE kayıtları saat bilgisi yoksa otomatik olarak 00:00:00'a çevrilir.
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE measurement_plans MODIFY start_date DATETIME NOT NULL');
            DB::statement('ALTER TABLE measurement_plans MODIFY end_date DATETIME NOT NULL');
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE measurement_plans MODIFY start_date DATE NOT NULL');
            DB::statement('ALTER TABLE measurement_plans MODIFY end_date DATE NOT NULL');
        }
    }
};
