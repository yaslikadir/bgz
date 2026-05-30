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
    Schema::table('users', function (Blueprint $table) {
        // Kullanıcı Bilgileri
        $table->string('username')->nullable()->after('name');
        $table->string('title')->nullable(); // Ünvan
        $table->string('department')->nullable();
        $table->string('user_code')->nullable();
        $table->string('home_phone')->nullable();
        $table->string('mobile_phone')->nullable();
        $table->text('address')->nullable();

        // Diğer Bilgiler
        $table->string('gender')->nullable();
        $table->string('birth_place')->nullable();
        $table->date('birth_date')->nullable();
        $table->date('hire_date')->nullable(); // İşe Giriş
        $table->string('tc_no', 11)->nullable();
        $table->string('blood_group')->nullable();
        $table->string('education_status')->nullable();
        $table->string('graduated_school')->nullable();
        $table->string('graduated_department')->nullable();
        $table->date('graduation_date')->nullable();
        $table->string('marital_status')->nullable();
        $table->date('marriage_date')->nullable();
        $table->string('bank_account')->nullable();

        // Dosya Yolları
        $table->string('profile_photo')->nullable();
        $table->string('signature_stamp')->nullable();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
