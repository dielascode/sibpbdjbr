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
    Schema::create('receipt_history_details', function (Blueprint $table) {
        $table->id();

        $table->foreignId('receipt_id')
            ->constrained('receipt_histories')
            ->cascadeOnDelete();

        $table->foreignId('item_id')
            ->constrained('items')
            ->restrictOnDelete();

        $table->unsignedInteger('qty');

        $table->foreignId('unit_id')
            ->constrained('units')
            ->restrictOnDelete();

        $table->date('expired_date')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receipt_history_details');
    }
};
