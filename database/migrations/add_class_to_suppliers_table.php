<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('suppliers', function (Blueprint $table) {
            // Katı veritabanı ilişkisi (Foreign Key) KULLANMADAN sütunu ekliyoruz
            $table->unsignedBigInteger('supplier_class_id')->nullable()->after('id');
            
            // Veri tabanında arama ve listelemeler hızlı olsun diye indeks ekliyoruz
            $table->index('supplier_class_id'); 
        });
    }

    public function down()
    {
        Schema::table('suppliers', function (Blueprint $table) {
            $table->dropIndex(['supplier_class_id']);
            $table->dropColumn('supplier_class_id');
        });
    }
};