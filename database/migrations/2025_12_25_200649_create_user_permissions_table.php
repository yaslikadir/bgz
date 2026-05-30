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
    Schema::create('user_permissions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Role yerine User
        $table->foreignId('module_id')->constrained()->onDelete('cascade');
        
        $table->tinyInteger('view_level')->default(0); 
        $table->boolean('can_create')->default(false);
        $table->tinyInteger('update_level')->default(0);
        $table->tinyInteger('delete_level')->default(0);
        $table->boolean('can_export')->default(false);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_permissions');
    }
};
