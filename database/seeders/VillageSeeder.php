<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VillageSeeder extends Seeder
{
    public function run(): void
    {
        $villages = [
            'Semboro' => [
                'Semboro',
                'Sidomekar',
                'Sidomulyo',
                'Pondokdalem',
                'Rejoagung',
            ],

            'Tanggul' => [
                'Tanggul Kulon',
                'Tanggul Wetan',
                'Darungan',
                'Kramat Sukoharjo',
                'Patemon',
            ],

            'Ajung' => [
                'Ajung',
                'Klompangan',
                'Mangaran',
                'Pancakarya',
                'Sukamakmur',
            ],
        ];

        foreach ($villages as $subdistrictName => $villageNames) {

            $subdistrict = DB::table('sub_districts')
                ->where('name', $subdistrictName)
                ->first();

            if (!$subdistrict) {
                continue;
            }

            foreach ($villageNames as $villageName) {
                DB::table('villages')->insertOrIgnore([
                    'subdistrict_id' => $subdistrict->id,
                    'name' => $villageName,
                ]);
            }
        }
    }
}
