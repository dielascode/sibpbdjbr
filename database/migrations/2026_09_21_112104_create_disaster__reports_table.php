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
        Schema::create('disaster_reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users');

            $table->foreignId('disaster_id')
                ->constrained('disasters');

            $table->foreignId('subdistrict_id')
                ->constrained('sub_districts');

            $table->foreignId('village_id')
                ->constrained('villages');

            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);

            $table->string('address', 500);

            $table->text('chronology')->nullable();

            $table->dateTime('date_time');

            $table->decimal('magnitude', 5, 2)->nullable();

            $table->string('duration', 100)->nullable();

            $table->enum('status',['menunggu', 'diproses', 'selesai']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disaster__reports');
    }
};
