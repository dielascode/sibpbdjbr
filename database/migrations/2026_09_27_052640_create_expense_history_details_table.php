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
    Schema::create('expense_history_details', function (Blueprint $table) {
        $table->id();

        $table->foreignId('expense_id')
            ->constrained('expense_histories')
            ->cascadeOnDelete();

        $table->foreignId('item_id')
            ->nullable()
            ->constrained('items')
            ->restrictOnDelete();

        $table->foreignId('package_id')
            ->nullable()
            ->constrained('packages')
            ->restrictOnDelete();

        $table->unsignedInteger('qty');

        $table->foreignId('unit_id')
            ->nullable()
            ->constrained('units')
            ->restrictOnDelete();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expense_history_details');
    }
};
