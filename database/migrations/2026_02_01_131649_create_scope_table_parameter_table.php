<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('scope_table_parameter', function (Blueprint $table) {
    $table->id();
    $table->foreignId('scope_table_id')->constrained()->cascadeOnDelete();
    $table->foreignId('scope_parameter_id')->constrained()->cascadeOnDelete();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scope_table_parameter');
    }
};
