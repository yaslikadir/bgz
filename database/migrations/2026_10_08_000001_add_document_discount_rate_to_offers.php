<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        Schema::table('offers', function (Blueprint $table) {
            $table->decimal('document_discount_rate', 8, 2)->default(0)->after('document_discount');
        });
    }
    public function down(): void
    {
        Schema::table('offers', function (Blueprint $table) {
            $table->dropColumn('document_discount_rate');
        });
    }
};
