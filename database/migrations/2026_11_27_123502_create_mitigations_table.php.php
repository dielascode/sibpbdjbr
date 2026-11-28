<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mitigations', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('slug', 120)->unique();
            $table->text('lead')->nullable();          // penjelasan singkat
            $table->string('photo')->nullable();       // nama file foto utama
            $table->unsignedSmallInteger('sort_order')->default(0);

            // [{tab, title, poster, steps:[...]}]
            $table->json('stages')->nullable();

            // Edukasi tambahan: [{label, items:[...]}]
            $table->string('tips_title')->nullable();
            $table->string('tips_poster')->nullable();
            $table->json('tips_groups')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mitigations');
    }
};