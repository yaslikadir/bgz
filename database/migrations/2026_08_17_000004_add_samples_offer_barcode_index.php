<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private string $indexName = 'samples_offer_barcode_idx';

    private function indexExists(): bool
    {
        return DB::table('information_schema.statistics')
            ->where('table_schema', DB::getDatabaseName())
            ->where('table_name', 'samples')
            ->where('index_name', $this->indexName)
            ->exists();
    }

    public function up(): void
    {
        if ($this->indexExists()) {
            return;
        }

        Schema::table('samples', function (Blueprint $table) {
            $table->index(['offer_id', 'barcode'], $this->indexName);
        });
    }

    public function down(): void
    {
        if (!$this->indexExists()) {
            return;
        }

        Schema::table('samples', function (Blueprint $table) {
            $table->dropIndex($this->indexName);
        });
    }
};
