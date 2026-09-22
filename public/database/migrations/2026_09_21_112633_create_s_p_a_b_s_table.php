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
        Schema::create('spabs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('subdistrict_id')
                ->constrained('sub_districts');

            $table->foreignId('village_id')
                ->constrained('villages');

            $table->string('name', 200);
            $table->string('address', 500);
            $table->text('desc');

            $table->enum('institution', [
                'dispendikprov',
                'kemenag',
                'dispendikkab'
            ]);

            $table->enum('level_education', [
                'SD',
                'SMP',
                'SMA',
                'SMK',
                'MI',
                'MTS',
                'MA',
                'MAK'
            ]);

            $table->string('status', 30);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('s_p_a_b_s');
    }
};
