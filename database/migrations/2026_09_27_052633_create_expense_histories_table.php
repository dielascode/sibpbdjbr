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
    Schema::create('expense_histories', function (Blueprint $table) {
        $table->id();

        $table->string('expen_number', 50)->unique();

        $table->date('date');

        $table->foreignId('incident_reports_id')
            ->constrained('incident_reports')
            ->restrictOnDelete();

        $table->foreignId('user_id')
            ->constrained('users')
            ->restrictOnDelete();

        $table->string('recipient', 150);

        $table->text('desc')->nullable();

        $table->string('photo')->nullable();
        
        $table->string('document')->nullable();

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expense_histories');
        Schema::table('expense_histories', function (Blueprint $table) {
        $table->dropColumn(['photo', 'document']);
    });
    }
};
