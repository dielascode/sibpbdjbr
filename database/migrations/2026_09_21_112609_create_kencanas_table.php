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
        Schema::create('kencanas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('subdistrict_id')
                ->constrained('sub_districts');

            $table->string('activity_name', 200);
            $table->text('desc');
            $table->string('status', 30);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kencanas');
    }
};
