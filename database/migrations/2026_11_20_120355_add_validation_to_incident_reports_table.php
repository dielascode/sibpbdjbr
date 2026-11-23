<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('incident_reports', function (Blueprint $table) {
        // default 'approved' supaya data lama dianggap sudah tervalidasi
        $table->enum('validation_status', ['pending', 'approved', 'rejected'])
            ->default('approved')->after('status_id');
        $table->text('validation_note')->nullable()->after('validation_status');
        $table->foreignId('validated_by')->nullable()->after('validation_note')
            ->constrained('users')->nullOnDelete();
        $table->timestamp('validated_at')->nullable()->after('validated_by');
    });
}

public function down(): void
{
    Schema::table('incident_reports', function (Blueprint $table) {
        $table->dropConstrainedForeignId('validated_by');
        $table->dropColumn(['validation_status', 'validation_note', 'validated_at']);
    });
}
};
