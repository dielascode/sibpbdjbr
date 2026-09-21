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
        Schema::create('pestanas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('subdistrict_id')
                ->constrained('sub_districts');

            $table->foreignId('village_id')
                ->constrained('villages');

            $table->string('name', 150);
            $table->string('address', 500);
            $table->string('contact', 20);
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
        Schema::dropIfExists('pestanas');
    }
};
