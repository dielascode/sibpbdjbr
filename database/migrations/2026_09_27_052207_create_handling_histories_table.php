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
    Schema::create('handling_histories', function (Blueprint $table) {
        $table->id();

        $table->foreignId('incident_reports_id')
            ->constrained('incident_reports')
            ->cascadeOnDelete();

        $table->foreignId('user_id')
            ->constrained('users')
            ->restrictOnDelete();

        $table->foreignId('status_id')
            ->constrained('incident_statuses')
            ->restrictOnDelete();

        $table->date('date');

        $table->string('action', 150);

        $table->text('desc')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('handling_histories');
    }
};
