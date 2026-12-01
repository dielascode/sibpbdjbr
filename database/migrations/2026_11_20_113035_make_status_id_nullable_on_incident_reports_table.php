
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
                $table->unsignedBigInteger('status_id')
                    ->nullable()
                    ->change();
            });
        }
    }

    public function down(): void
    {
        // Tidak mengembalikan status_id menjadi NOT NULL
        // karena mungkin sudah terdapat data dengan status_id NULL.
    }
};
