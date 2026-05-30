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
    Schema::create('settings', function (Blueprint $table) {
        $table->id();
        $table->string('key')->unique(); // örn: site_title, mail_host
        $table->text('value')->nullable(); // örn: QMS Yazılımı, smtp.gmail.com
        $table->timestamps();
    });

    // Varsayılan Ayarları Ekle
    DB::table('settings')->insert([
        ['key' => 'site_title', 'value' => 'QMS Kalite Yönetim'],
        ['key' => 'company_name', 'value' => 'Örnek Firma A.Ş.'],
        ['key' => 'site_logo', 'value' => null],
        ['key' => 'site_favicon', 'value' => null],
        ['key' => 'mail_mailer', 'value' => 'smtp'],
        ['key' => 'mail_host', 'value' => 'smtp.mailtrap.io'],
        ['key' => 'mail_port', 'value' => '2525'],
        ['key' => 'mail_username', 'value' => ''],
        ['key' => 'mail_password', 'value' => ''],
        ['key' => 'mail_encryption', 'value' => 'tls'],
        ['key' => 'mail_from_address', 'value' => 'no-reply@qms.com'],
    ]);
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
