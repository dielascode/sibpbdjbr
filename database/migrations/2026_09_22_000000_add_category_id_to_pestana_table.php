<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     *
     * Catatan: sesuaikan nama tabel ('pestana') dan tabel referensi
     * ('categories') jika di project kamu penamaannya berbeda.
     */
    public function up(): void
    {
        Schema::table('pestanas', function (Blueprint $table) {
            $table->foreignId('category_id')
                ->nullable()
                ->after('subdistrict_id')
                ->constrained('categories')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pestanas', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
        });
    }
};
