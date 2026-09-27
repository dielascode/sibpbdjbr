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
    Schema::create('expense_history_detail_batches', function (Blueprint $table) {
        $table->id();

        $table->foreignId('expense_detail_id')
            ->constrained('expense_history_details')
            ->cascadeOnDelete();

        $table->foreignId('batch_id')
            ->constrained('batch_stocks')
            ->restrictOnDelete();

        $table->unsignedInteger('qty');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expense_history_detail_batches');
    }
};
