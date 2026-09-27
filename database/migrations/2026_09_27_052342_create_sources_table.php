<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('sources', function (Blueprint $table) {
        $table->id();
        // Gunakan enum agar data terkunci di database
        $table->enum('name', ['BPBD Provinsi', 'BNPB Pusat', 'APBD Pemkab']); 
        $table->string('description')->nullable(); 
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}
};