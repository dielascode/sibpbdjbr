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
        Schema::create('type_of_incidents', function (Blueprint $table) {
            $table->id();

            $table->foreignId('event_id')
                ->constrained('type_of_events')
                ->cascadeOnDelete();

            $table->string('name', 100)->unique();

            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('type_of_incidents');
    }
};
