<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trc_assignments', function (Blueprint $table) {
            $table->unique(
                'incident_report_id',
                'trc_assignments_incident_report_id_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('trc_assignments', function (Blueprint $table) {
            $table->dropUnique(
                'trc_assignments_incident_report_id_unique'
            );
        });
    }
};