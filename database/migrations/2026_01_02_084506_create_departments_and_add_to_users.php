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
    // 1. Departmanlar Tablosu
    Schema::create('departments', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Satış, Muhasebe, Yazılım vb.
        $table->string('code')->unique(); // SAT, MUH, YAZ
        $table->timestamps();
    });

    // 2. Users Tablosuna Departman Ekleme
    Schema::table('users', function (Blueprint $table) {
        $table->foreignId('department_id')->nullable()->after('id')->constrained('departments');
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('departments_and_add_to_users');
    }
};
