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
    Schema::create('batch_stocks', function (Blueprint $table) {
        $table->id();

        $table->foreignId('item_id')
            ->constrained('items')
            ->restrictOnDelete();

        $table->foreignId('receipt_detail_id')
            ->nullable()
            ->constrained('receipt_history_details')
            ->restrictOnDelete();

        $table->foreignId('package_detail_id')
            ->nullable()
            ->constrained('package_details')
            ->restrictOnDelete();

        $table->string('batch_number', 50)->unique();

        $table->date('date_in');

        $table->date('date_exp')->nullable();

        $table->unsignedInteger('qty_in');

        $table->unsignedInteger('qty_avb')->default(0);

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('batch_stocks');
    }
};
