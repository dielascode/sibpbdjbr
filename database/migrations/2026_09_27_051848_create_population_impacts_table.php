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
        Schema::create('population_impacts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('incident_reports_id')
                ->constrained('incident_reports')
                ->cascadeOnDelete();

            $table->unsignedInteger('affected_kk')->default(0);
            $table->unsignedInteger('affected_people')->default(0);

            $table->unsignedInteger('elderly')->default(0);
            $table->unsignedInteger('toddler')->default(0);
            $table->unsignedInteger('pregnant')->default(0);

            $table->unsignedInteger('risk_kk')->default(0);

            $table->unsignedInteger('evacuated_kk')->default(0);
            $table->unsignedInteger('evacuated_people')->default(0);

            $table->unsignedInteger('handled_kk')->default(0);
            $table->unsignedInteger('handled_people')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('population_impacts');
    }
};
