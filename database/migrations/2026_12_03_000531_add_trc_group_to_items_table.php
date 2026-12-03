
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->string('trc_group', 20)
                ->nullable()
                ->after('name');
        });
        DB::table('items')
            ->whereIn('category_id', function ($query) {
                $query->select('id')
                    ->from('category_items')
                    ->whereIn('name', ['Makanan', 'minuman']);
            })
            ->update(['trc_group' => 'logistik']);
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn('trc_group');
        });
    }
};
