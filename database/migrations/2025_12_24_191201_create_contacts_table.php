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
    Schema::create('contacts', function (Blueprint $table) {
        $table->id();
        $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
        
        // Kontak Bilgileri
        $table->string('full_name');
        $table->string('title')->nullable();
        $table->string('department')->nullable();
        $table->string('work_phone')->nullable();
        $table->string('extension')->nullable();
        $table->string('mobile_phone')->nullable();
        $table->string('email')->nullable();
        $table->string('email2')->nullable();
        $table->string('fax')->nullable();

        // Diğer Bilgiler
        $table->string('address_type')->nullable();
        $table->string('decision_status')->nullable();
        $table->string('relationship_status')->nullable();
        $table->boolean('is_active')->default(true); // Hata aldığınız kritik sütun
        $table->string('gender')->nullable();
        $table->date('birth_date')->nullable();
        $table->string('marital_status')->nullable();
        $table->date('anniversary_date')->nullable();
        $table->text('notes')->nullable();

        // Sağ Sütun Alanları
        $table->string('assistant_name')->nullable();
        $table->string('assistant_phone')->nullable();
        $table->string('business_card_path')->nullable();
        $table->softDeletes();
        $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
