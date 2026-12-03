
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('category_items', function (Blueprint $table) {
            $table->string('trc_category', 20)
                ->nullable()
                ->after('name');
        });

        // Pemetaan awal berdasarkan kategori yang sudah ada.
        DB::table('category_items')
            ->whereRaw('LOWER(name) IN (?, ?)', ['makanan', 'minuman'])
            ->update(['trc_category' => 'Logistik']);

        DB::table('category_items')
            ->whereRaw('LOWER(name) = ?', ['peralatan'])
            ->update(['trc_category' => 'Peralatan']);
    }

    public function down(): void
    {
        Schema::table('category_items', function (Blueprint $table) {
            $table->dropColumn('trc_category');
        });
    }
};
