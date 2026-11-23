
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Hapus FK incident_reports jika masih ada
        $fk1 = DB::select("
            SELECT CONSTRAINT_NAME
            FROM information_schema.KEY_COLUMN_USAGE
            WHERE TABLE_SCHEMA = DATABASE()
            AND TABLE_NAME = 'incident_reports'
            AND CONSTRAINT_NAME = 'incident_reports_status_id_foreign'
        ");

        if (count($fk1) > 0) {
            DB::statement("
                ALTER TABLE incident_reports
                DROP FOREIGN KEY incident_reports_status_id_foreign
            ");
        }

        // Hapus FK handling_histories jika masih ada
        $fk2 = DB::select("
            SELECT CONSTRAINT_NAME
            FROM information_schema.KEY_COLUMN_USAGE
            WHERE TABLE_SCHEMA = DATABASE()
            AND TABLE_NAME = 'handling_histories'
            AND CONSTRAINT_NAME = 'handling_histories_status_id_foreign'
        ");

        if (count($fk2) > 0) {
            DB::statement("
                ALTER TABLE handling_histories
                DROP FOREIGN KEY handling_histories_status_id_foreign
            ");
        }

        // Hapus tabel jika masih ada
        Schema::dropIfExists('incident_statuses');
    }

    public function down(): void
    {
        // Tidak melakukan rollback otomatis
    }
};
