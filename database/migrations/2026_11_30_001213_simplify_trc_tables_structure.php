
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Riwayat aktivitas dan kedatangan
        |--------------------------------------------------------------------------
        */

        Schema::table('trc_assignment_status_histories', function (Blueprint $table) {
            $table->string('event_type', 50)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->decimal('accuracy', 8, 2)->nullable();
        });

        /*
        |--------------------------------------------------------------------------
        | 2. Data asesmen
        |--------------------------------------------------------------------------
        */

        Schema::table('trc_assessments', function (Blueprint $table) {
            $table->json('assessment_data')->nullable();
        });

        /*
        |--------------------------------------------------------------------------
        | 3. Laporan situasi
        |--------------------------------------------------------------------------
        */

        Schema::table('trc_situation_reports', function (Blueprint $table) {
            $table->json('report_data')->nullable();
            $table->json('attachments')->nullable();
        });

        /*
        |--------------------------------------------------------------------------
        | 4. Permintaan kebutuhan
        |--------------------------------------------------------------------------
        | Kolom purpose yang sudah ada dapat digunakan untuk menyimpan
        | alasan permintaan dari form Flutter.
        */

        Schema::table('trc_resource_requests', function (Blueprint $table) {
            $table->string('category', 50)->nullable();
            $table->string('item_name')->nullable();
            $table->decimal('quantity', 12, 2)->nullable();
            $table->string('unit', 50)->nullable();
            $table->string('priority', 30)->nullable();
            $table->string('location')->nullable();
            $table->dateTime('needed_at')->nullable();
            $table->text('note')->nullable();
            $table->json('attachments')->nullable();
            $table->json('status_logs')->nullable();
            $table->decimal('approved_quantity', 12, 2)->nullable();
            $table->decimal('prepared_quantity', 12, 2)->nullable();
            $table->decimal('received_quantity', 12, 2)->nullable();
            $table->text('follow_up')->nullable();
        });

        /*
        |--------------------------------------------------------------------------
        | 5. Laporan akhir
        |--------------------------------------------------------------------------
        */

        Schema::table('trc_final_reports', function (Blueprint $table) {
            $table->json('report_data')->nullable();
            $table->json('checklist')->nullable();
            $table->json('attachments')->nullable();
            $table->boolean('handover')->default(false);
            $table->unsignedInteger('revision')->default(0);
        });

        /*
        |--------------------------------------------------------------------------
        | 6. Hapus lima tabel yang tidak lagi diperlukan
        |--------------------------------------------------------------------------
        | Tabel anak dihapus terlebih dahulu agar foreign key aman.
        */

        Schema::dropIfExists('trc_assignment_arrivals');
        Schema::dropIfExists('trc_situation_report_attachments');
        Schema::dropIfExists('trc_resource_request_items');
        Schema::dropIfExists('trc_final_report_checklists');
        Schema::dropIfExists('trc_final_report_attachments');
    }

    public function down(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Kembalikan lima tabel yang dihapus
        |--------------------------------------------------------------------------
        */

        Schema::create('trc_assignment_arrivals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')
                ->constrained('trc_assignments')
                ->cascadeOnDelete();
            $table->foreignId('confirmed_by')
                ->constrained('users')
                ->restrictOnDelete();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('address')->nullable();
            $table->timestamp('arrived_at')->nullable();
            $table->timestamps();
        });

        Schema::create('trc_situation_report_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('situation_report_id')
                ->constrained('trc_situation_reports')
                ->cascadeOnDelete();
            $table->string('file_path');
            $table->string('file_name')->nullable();
            $table->string('caption')->nullable();
            $table->timestamps();
        });

        Schema::create('trc_resource_request_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resource_request_id')
                ->constrained('trc_resource_requests')
                ->cascadeOnDelete();
            $table->string('item_type', 50)->nullable();
            $table->string('item_name');
            $table->decimal('quantity', 12, 2);
            $table->string('unit', 50)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('trc_final_report_checklists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('final_report_id')
                ->constrained('trc_final_reports')
                ->cascadeOnDelete();
            $table->string('item_name');
            $table->boolean('is_completed')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('trc_final_report_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('final_report_id')
                ->constrained('trc_final_reports')
                ->cascadeOnDelete();
            $table->string('file_path');
            $table->string('file_name')->nullable();
            $table->string('caption')->nullable();
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | Hapus kolom tambahan dari tabel yang sudah ada
        |--------------------------------------------------------------------------
        */

        Schema::table('trc_assignment_status_histories', function (Blueprint $table) {
            $table->dropColumn([
                'event_type',
                'latitude',
                'longitude',
                'accuracy',
            ]);
        });

        Schema::table('trc_assessments', function (Blueprint $table) {
            $table->dropColumn('assessment_data');
        });

        Schema::table('trc_situation_reports', function (Blueprint $table) {
            $table->dropColumn([
                'report_data',
                'attachments',
            ]);
        });

        Schema::table('trc_resource_requests', function (Blueprint $table) {
            $table->dropColumn([
                'category',
                'item_name',
                'quantity',
                'unit',
                'priority',
                'location',
                'needed_at',
                'note',
                'attachments',
                'status_logs',
                'approved_quantity',
                'prepared_quantity',
                'received_quantity',
                'follow_up',
            ]);
        });

        Schema::table('trc_final_reports', function (Blueprint $table) {
            $table->dropColumn([
                'report_data',
                'checklist',
                'attachments',
                'handover',
                'revision',
            ]);
        });
    }
};
