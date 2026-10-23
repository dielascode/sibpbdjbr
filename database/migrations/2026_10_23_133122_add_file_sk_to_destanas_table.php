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
        Schema::table('destanas', function (Blueprint $table) {
            // Menambahkan kolom setelah kolom 'status' yang ada di database
            $table->string('file_sk')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('destanas', function (Blueprint $table) {
            $table->dropColumn('file_sk');
        });
    }
};
