<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sub_districts', function (Blueprint $table) {
            $table->decimal('center_latitude', 10, 7)->nullable()->after('name');
            $table->decimal('center_longitude', 10, 7)->nullable()->after('center_latitude');
        });
    }

    public function down(): void
    {
        Schema::table('sub_districts', function (Blueprint $table) {
            $table->dropColumn(['center_latitude', 'center_longitude']);
        });
    }
};