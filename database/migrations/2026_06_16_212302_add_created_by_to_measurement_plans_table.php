<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('measurement_plans', function (Blueprint $table) {
            // offer_id'den sonra eklenecek şekilde ayarladık, boş bırakılabilir (nullable) yaptık ki eski kayıtlar patlamasın.
            $table->unsignedBigInteger('created_by')->nullable()->after('offer_id');
        });
    }

    public function down(): void
    {
        Schema::table('measurement_plans', function (Blueprint $table) {
            $table->dropColumn('created_by');
        });
    }
};