<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('samples', function (Blueprint $table) {
            if (! Schema::hasIndex('samples', 'samples_offer_barcode_idx')) {
                $table->index(['offer_id', 'barcode'], 'samples_offer_barcode_idx');
            }
            if (! Schema::hasIndex('samples', 'samples_offer_id_idx')) {
                $table->index(['offer_id', 'id'], 'samples_offer_id_idx');
            }
        });
    }

    public function down(): void
    {
        Schema::table('samples', function (Blueprint $table) {
            if (Schema::hasIndex('samples', 'samples_offer_barcode_idx')) {
                $table->dropIndex('samples_offer_barcode_idx');
            }
            if (Schema::hasIndex('samples', 'samples_offer_id_idx')) {
                $table->dropIndex('samples_offer_id_idx');
            }
        });
    }
};
