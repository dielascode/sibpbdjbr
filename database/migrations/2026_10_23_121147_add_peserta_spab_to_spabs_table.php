<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('spabs', function (Blueprint $table) {
            $table->text('peserta_spab')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('spabs', function (Blueprint $table) {
            $table->dropColumn('peserta_spab');
        });
   
    }
};
