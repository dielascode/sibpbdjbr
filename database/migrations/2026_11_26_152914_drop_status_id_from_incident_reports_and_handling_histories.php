<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('incident_reports', 'status_id')) {
            Schema::table('incident_reports', function (Blueprint $table) {
                $table->dropColumn('status_id');
            });
        }

        if (Schema::hasColumn('handling_histories', 'status_id')) {
            Schema::table('handling_histories', function (Blueprint $table) {
                $table->dropColumn('status_id');
            });
        }
    }

    public function down(): void
    {
        // tidak dikembalikan
    }
};