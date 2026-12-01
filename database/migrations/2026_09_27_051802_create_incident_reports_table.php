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
        Schema::create('incident_reports', function (Blueprint $table) {
            $table->id();

            $table->date('date');

            $table->foreignId('event_id')
                ->constrained('type_of_events')
                ->restrictOnDelete();

            $table->foreignId('incident_id')
                ->constrained('type_of_incidents')
                ->restrictOnDelete();

            $table->foreignId('spot_id')
                ->constrained('type_of_spots')
                ->restrictOnDelete();

            $table->foreignId('subdistrict_id')
                ->constrained('sub_districts')
                ->restrictOnDelete();

            $table->foreignId('village_id')
                ->constrained('villages')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Status laporan kejadian
            $table->foreignId('status_id')
                ->constrained('incident_statuses')
                ->restrictOnDelete();

            $table->string('hamlet', 100)->nullable();
            $table->string('street', 150)->nullable();
            $table->string('rt', 3)->nullable();
            $table->string('rw', 3)->nullable();

            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->text('desc')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incident_reports');
    }
};
