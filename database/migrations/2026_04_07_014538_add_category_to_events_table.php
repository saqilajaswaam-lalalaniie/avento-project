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
            Schema::table('events', function (Blueprint $table) {
                // Kita tambah kolom category setelah kolom title
                $table->string('category')->after('title')->default('Lomba'); 
            });
        }



    /**
     * Reverse the migrations.
     */
    public function down()
        {
            Schema::table('events', function (Blueprint $table) {
                $table->dropColumn('category');
            });
        }
};
