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
        Schema::create('victims', function (Blueprint $table) {
            $table->id();

            $table->foreignId('incident_reports_id')
                ->constrained('incident_reports')
                ->cascadeOnDelete();

            $table->unsignedInteger('wound')->default(0);
            $table->unsignedInteger('died')->default(0);
            $table->unsignedInteger('missing')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('victims');
    }
};
