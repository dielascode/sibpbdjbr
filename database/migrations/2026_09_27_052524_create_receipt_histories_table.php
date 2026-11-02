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
    Schema::create('receipt_histories', function (Blueprint $table) {
        $table->id();

        $table->string('rec_number', 50)->unique();

        $table->date('date');

        $table->foreignId('source_id')
            ->constrained('sources')
            ->restrictOnDelete();

        $table->foreignId('storage_id')
            ->constrained('storages')
            ->restrictOnDelete();

        $table->foreignId('user_id')
            ->constrained('users')
            ->restrictOnDelete();

        $table->text('desc')->nullable();

        $table->string('photo')->nullable();
        
        $table->string('document')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receipt_histories');
    }
};
