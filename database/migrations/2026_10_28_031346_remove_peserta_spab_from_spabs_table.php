<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('spabs', 'peserta_spab')) {
            Schema::table('spabs', function (Blueprint $table) {
                $table->dropColumn('peserta_spab');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasColumn('spabs', 'peserta_spab')) {
            Schema::table('spabs', function (Blueprint $table) {
                $table->text('peserta_spab')->nullable();
            });
        }
    }
};