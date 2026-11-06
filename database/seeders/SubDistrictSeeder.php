<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SubDistrict;

class SubDistrictSeeder extends Seeder
{
    public function run(): void
    {
        $subdistricts = [
            'Ajung',
            'Ambulu',
            'Arjasa',
            'Bangsalsari',
            'Balung',
            'Gumukmas',
            'Jelbuk',
            'Jenggawah',
            'Jombang',
            'Kalisat',
            'Kaliwates',
            'Kencong',
            'Ledokombo',
            'Mayang',
            'Mumbulsari',
            'Panti',
            'Pakusari',
            'Patrang',
            'Puger',
            'Rambipuji',
            'Semboro',
            'Silo',
            'Sukorambi',
            'Sukowono',
            'Sumberbaru',
            'Sumberjambe',
            'Sumbersari',
            'Tanggul',
            'Tempurejo',
            'Umbulsari',
            'Wuluhan',
        ];

        foreach ($subdistricts as $name) {
            $normalizedName = strtolower(str_replace(' ', '', $name));

            $existing = SubDistrict::all()->first(
                fn ($item) =>
                    strtolower(str_replace(' ', '', $item->name))
                    === $normalizedName
            );

            if (!$existing) {
                SubDistrict::create(['name' => $name]);
            } elseif ($existing->name !== $name) {
                $existing->update(['name' => $name]);
            }
        }
    }
}
