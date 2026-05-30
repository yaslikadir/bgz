<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    // Sütun listesini bir diziye alalım
    $columns = [
        'description' => 'text',
        'sampling_location' => 'text',
        'coordinate_x' => 'string',
        'coordinate_y' => 'string',
        'sampling_start_date' => 'dateTime',
        'sampling_end_date' => 'dateTime',
        'sampling_purpose' => 'string',
        'sampling_standard' => 'string',
        'sampling_method' => 'string',
        'packaging_type' => 'string',
        'is_protected' => 'string',
        'transport_method' => 'string',
        'seal_number' => 'string',
        'total_volume' => 'string',
        'environment_temp' => 'string',
        'has_witness_sample' => 'string',
        'witness_seal_number' => 'string',
        'report_number' => 'string',
        'pre_treatments' => 'text',
    ];

    Schema::table('samples', function ($table) use ($columns) {
        foreach ($columns as $columnName => $columnType) {
            // Sadece veritabanında yoksa ekle
            if (!Schema::hasColumn('samples', $columnName)) {
                $table->{$columnType}($columnName)->nullable();
            }
        }
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('samples', function (Blueprint $table) {
            //
        });
    }
};
