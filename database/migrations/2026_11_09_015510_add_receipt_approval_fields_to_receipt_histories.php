
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('receipt_histories', function (Blueprint $table) {
            $table->string('status', 20)->default('approved');
            $table->timestamp('submitted_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('rejection_reason')->nullable();
        });

        Schema::table('receipt_history_details', function (Blueprint $table) {
            $table->string('batch_number', 50)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('receipt_histories', function (Blueprint $table) {
            $table->dropForeign(['reviewed_by']);

            $table->dropColumn([
                'status',
                'submitted_at',
                'reviewed_by',
                'reviewed_at',
                'rejection_reason',
            ]);
        });

        Schema::table('receipt_history_details', function (Blueprint $table) {
            $table->dropColumn('batch_number');
        });
    }
};
