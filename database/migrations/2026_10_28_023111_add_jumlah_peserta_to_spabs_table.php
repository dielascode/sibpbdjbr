<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('spabs', function (Blueprint $table) {
            $table->unsignedInteger('jumlah_siswa')
                ->default(0);

            $table->unsignedInteger('jumlah_guru')
                ->default(0);

            $table->unsignedInteger('jumlah_tenaga_kependidikan')
                ->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('spabs', function (Blueprint $table) {
            $table->dropColumn([
                'jumlah_siswa',
                'jumlah_guru',
                'jumlah_tenaga_kependidikan',
            ]);
        });
    }
};