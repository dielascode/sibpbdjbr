<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubDistrictSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $subdistricts = [
        'Semboro',
        'Tanggul',
        'Ajung',
        'Petung',
        'Bangsalsari',
        'Ambulu',
        'Patrang',
        'Sumber Sari',
    ];

    foreach ($subdistricts as $subdistrict) {
        DB::table('sub_districts')->insert([
            'name' => $subdistrict,
        ]);
    }
}
}
