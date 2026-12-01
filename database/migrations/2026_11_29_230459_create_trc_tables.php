
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Pastikan role users dapat menampung role TRC
        |--------------------------------------------------------------------------
        | Migration users awal menggunakan ENUM yang belum memiliki role trc.
        | Ubah menjadi VARCHAR agar role yang sudah ada tetap tersimpan.
        */
        DB::statement("ALTER TABLE users MODIFY role VARCHAR(50) NOT NULL");

        /*
        |--------------------------------------------------------------------------
        | 1. PENUGASAN TRC
        |--------------------------------------------------------------------------
        */
        Schema::create('trc_assignments', function (Blueprint $table) {
            $table->id();
            $table->string('assignment_number')->unique();

            $table->foreignId('incident_report_id')
                ->constrained('incident_reports')
                ->restrictOnDelete();

            $table->foreignId('assigned_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('priority')->default('medium');
            $table->text('instructions')->nullable();

            $table->string('status')->default('new');

            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('departed_at')->nullable();
            $table->timestamp('arrived_at')->nullable();
            $table->timestamp('handling_started_at')->nullable();
            $table->timestamp('final_report_submitted_at')->nullable();
            $table->timestamp('verified_at')->nullable();

            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('verification_note')->nullable();
            $table->text('completion_note')->nullable();

            $table->timestamps();

            $table->index(['status', 'priority']);
        });

        /*
        |--------------------------------------------------------------------------
        | 2. ANGGOTA PETUGAS TRC
        |--------------------------------------------------------------------------
        */
        Schema::create('trc_assignment_members', function (Blueprint $table) {
            $table->id();

            $table->foreignId('assignment_id')
                ->constrained('trc_assignments')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('member_role')->default('member');
            $table->timestamps();

            $table->unique(['assignment_id', 'user_id']);
        });

        /*
        |--------------------------------------------------------------------------
        | 3. RIWAYAT STATUS PENUGASAN
        |--------------------------------------------------------------------------
        */
        Schema::create('trc_assignment_status_histories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('assignment_id')
                ->constrained('trc_assignments')
                ->cascadeOnDelete();

            $table->foreignId('changed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('previous_status')->nullable();
            $table->string('new_status');
            $table->text('note')->nullable();

            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | 4. KONFIRMASI KEDATANGAN DI LOKASI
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
            $table->text('address')->nullable();
            $table->timestamp('arrived_at');

            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | 5. ASESMEN DAN PENANGANAN TRC
        |--------------------------------------------------------------------------
        */
        Schema::create('trc_assessments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('assignment_id')
                ->constrained('trc_assignments')
                ->cascadeOnDelete();

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->text('initial_condition')->nullable();
            $table->text('assessment_result')->nullable();
            $table->text('impact_description')->nullable();
            $table->text('handling_action')->nullable();
            $table->text('obstacles')->nullable();
            $table->text('recommendation')->nullable();

            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | 6. LAPORAN SITUASI LAPANGAN
        |--------------------------------------------------------------------------
        */
        Schema::create('trc_situation_reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('assignment_id')
                ->constrained('trc_assignments')
                ->cascadeOnDelete();

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('report_number')->nullable();
            $table->text('situation')->nullable();
            $table->text('impact_update')->nullable();
            $table->text('handling_update')->nullable();
            $table->text('obstacles')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->timestamp('reported_at')->nullable();
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | 7. FOTO LAPORAN SITUASI
        |--------------------------------------------------------------------------
        */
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

        /*
        |--------------------------------------------------------------------------
        | 8. PENGAJUAN KEBUTUHAN LOGISTIK
        |--------------------------------------------------------------------------
        */
        Schema::create('trc_resource_requests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('assignment_id')
                ->constrained('trc_assignments')
                ->cascadeOnDelete();

            $table->foreignId('requested_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('request_number')->unique();
            $table->text('purpose')->nullable();

            // submitted, pending, approved, rejected,
            // preparing, distributed, received
            $table->string('status')->default('submitted');

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_note')->nullable();

            $table->timestamp('distributed_at')->nullable();
            $table->timestamp('received_at')->nullable();
            $table->text('receipt_note')->nullable();

            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | 9. DETAIL KEBUTUHAN LOGISTIK
        |--------------------------------------------------------------------------
        */
        Schema::create('trc_resource_request_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('resource_request_id')
                ->constrained('trc_resource_requests')
                ->cascadeOnDelete();

            // personnel, equipment, logistics, other
            $table->string('item_type');
            $table->string('item_name');
            $table->decimal('quantity', 12, 2);
            $table->string('unit')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | 10. LAPORAN AKHIR
        |--------------------------------------------------------------------------
        */
        Schema::create('trc_final_reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('assignment_id')
                ->unique()
                ->constrained('trc_assignments')
                ->cascadeOnDelete();

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->text('summary')->nullable();
            $table->text('final_condition')->nullable();
            $table->text('handling_result')->nullable();
            $table->text('remaining_impact')->nullable();
            $table->text('recommendation')->nullable();
            $table->text('handover_note')->nullable();

            // draft, submitted, revision, approved
            $table->string('status')->default('draft');

            $table->timestamp('submitted_at')->nullable();

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_note')->nullable();

            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | 11. CHECKLIST LAPORAN AKHIR
        |--------------------------------------------------------------------------
        */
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

        /*
        |--------------------------------------------------------------------------
        | 12. DOKUMENTASI LAPORAN AKHIR
        |--------------------------------------------------------------------------
        */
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
    }

    public function down(): void
    {
        Schema::dropIfExists('trc_final_report_attachments');
        Schema::dropIfExists('trc_final_report_checklists');
        Schema::dropIfExists('trc_final_reports');
        Schema::dropIfExists('trc_resource_request_items');
        Schema::dropIfExists('trc_resource_requests');
        Schema::dropIfExists('trc_situation_report_attachments');
        Schema::dropIfExists('trc_situation_reports');
        Schema::dropIfExists('trc_assessments');
        Schema::dropIfExists('trc_assignment_arrivals');
        Schema::dropIfExists('trc_assignment_status_histories');
        Schema::dropIfExists('trc_assignment_members');
        Schema::dropIfExists('trc_assignments');

        // role sengaja tidak dikembalikan ke ENUM agar data role TRC
        // tidak terhapus jika migration ini di-rollback.
    }
};
