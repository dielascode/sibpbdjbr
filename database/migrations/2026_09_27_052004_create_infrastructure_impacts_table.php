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
    Schema::create('infrastructure_impacts', function (Blueprint $table) {
        $table->id();

        $table->foreignId('incident_reports_id')
            ->constrained('incident_reports')
            ->cascadeOnDelete();

        $table->foreignId('infrastructures_id')
            ->constrained('infrastructures')
            ->restrictOnDelete();

        $table->unsignedInteger('qty')->default(0);

        $table->decimal('wide', 12, 2)->nullable();

        $table->unsignedInteger('light_damaged')->default(0);
        $table->unsignedInteger('medium_damaged')->default(0);
        $table->unsignedInteger('heavy_damaged')->default(0);

        $table->text('desc')->nullable();

        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('infrastructure_impacts');
    }
};
