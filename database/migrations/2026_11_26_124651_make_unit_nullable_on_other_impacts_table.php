<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('other_impacts', function (Blueprint $table) {
            $table->string('unit', 30)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('other_impacts', function (Blueprint $table) {
            $table->string('unit', 30)->default('-')->change();
        });
    }
};