<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::dropIfExists('education');

        if (Schema::hasTable('categories') && Schema::hasColumn('categories', 'type')) {
            DB::table('categories')->where('type', 'edukasi')->delete();

            Schema::table('categories', function (Blueprint $table) {
                $table->dropIndex(['type']);
                $table->dropColumn('type');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('categories') && ! Schema::hasColumn('categories', 'type')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->string('type')
                    ->default('berita')
                    ->index();
            });
        }

        if (! Schema::hasTable('education')) {
            Schema::create('education', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users');
                $table->foreignId('category_id')->constrained('categories');
                $table->string('title', 200);
                $table->text('desc');
                $table->string('link_youtube', 500);
                $table->timestamps();
            });
        }
    }
};
