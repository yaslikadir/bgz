<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('samples', function (Blueprint $table) {
            // Eğer sütunlar yoksa ekle (Güvenlik kontrolü)
            if (!Schema::hasColumn('samples', 'arrival_type')) {
                $table->string('arrival_type')->nullable()->after('status')->comment('Kargo, Elden vb.');
            }
            
            if (!Schema::hasColumn('samples', 'sampler_id')) {
                $table->unsignedBigInteger('sampler_id')->nullable()->after('arrival_type')->comment('Numuneyi alan personel');
            }
        });
    }

    public function down()
    {
        Schema::table('samples', function (Blueprint $table) {
            $table->dropColumn(['arrival_type', 'sampler_id']);
        });
    }
};