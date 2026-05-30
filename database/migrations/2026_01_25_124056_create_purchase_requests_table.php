<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('purchase_requests', function (Blueprint $table) {
        $table->id();
        $table->string('request_no')->unique(); // Örn: SAT-2026-0001
        $table->foreignId('requester_id')->constrained('users'); // Talebi yapan
        $table->foreignId('department_id')->constrained('departments'); 
        $table->string('priority')->default('Normal'); // Düşük, Normal, Acil
        $table->enum('status', ['Pending', 'Approved', 'Rejected', 'Ordered', 'Completed'])->default('Pending');
        $table->text('reason')->nullable(); // Talep Nedeni
        $table->decimal('estimated_budget', 15, 2)->nullable(); // Finansal Sınırlandırma
        $table->timestamps();
    });

    // Talep Edilen Kalemler
    Schema::create('purchase_request_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('purchase_request_id')->constrained()->onDelete('cascade');
        $table->foreignId('material_id')->constrained('materials'); // Envanterle entegre
        $table->decimal('quantity', 15, 2);
        $table->string('unit');
        $table->text('technical_specifications')->nullable(); // ISO 17025 Teknik Şartlar
        $table->timestamps();
    });
}
};
