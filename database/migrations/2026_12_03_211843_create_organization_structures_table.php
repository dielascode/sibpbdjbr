<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organization_structures', function (Blueprint $table) {
            $table->id();
            // 1 = Pimpinan Utama (Kepala Badan), 2 = Sekretariat & Bidang
            $table->unsignedTinyInteger('tier')->default(2)->index();
            // Label utama kotak, contoh: "Kepala Badan (KABAN)", "Sekretariat", "Bidang 1"
            $table->string('unit_name', 100);
            // Sub-label jabatan/bidang, contoh: "Sekretaris Badan", "Bidang Pencegahan & Kesiapsiagaan"
            $table->string('position_title', 150)->nullable();
            // Nama pejabat beserta gelar
            $table->string('official_name', 150);
            // Urutan posisi kotak dari kiri ke kanan
            $table->unsignedTinyInteger('sort_order')->default(1)->index();
            // Status tampil pada halaman publik
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organization_structures');
    }
};
