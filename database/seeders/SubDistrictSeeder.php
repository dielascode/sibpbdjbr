<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SubDistrict;

class SubDistrictSeeder extends Seeder
{
    public function run(): void
    {
        /**
         * Format: 'Nama Kecamatan' => [center_latitude, center_longitude]
         *
         * PERHATIAN: koordinat di bawah adalah PERKIRAAN titik tengah kecamatan.
         * Verifikasi tiap titik (paste "lat, lng" ke Google Maps) lalu perbaiki
         * jika meleset. Idealnya diganti dengan centroid dari GeoJSON BIG/BPS.
         */
        $subdistricts = [
            'Ajung'        => [-8.2200, 113.6300],
            'Ambulu'       => [-8.3560, 113.6100],
            'Arjasa'       => [-8.1200, 113.7400],
            'Bangsalsari'  => [-8.2050, 113.5450],
            'Balung'       => [-8.2700, 113.5450],
            'Gumukmas'     => [-8.3200, 113.3900],
            'Jelbuk'       => [-8.0900, 113.7600],
            'Jenggawah'    => [-8.2650, 113.6600],
            'Jombang'      => [-8.2500, 113.4200],
            'Kalisat'      => [-8.1150, 113.8000],
            'Kaliwates'    => [-8.1850, 113.6850],
            'Kencong'      => [-8.2700, 113.3800],
            'Ledokombo'    => [-8.1400, 113.8600],
            'Mayang'       => [-8.1800, 113.7900],
            'Mumbulsari'   => [-8.2700, 113.7600],
            'Panti'        => [-8.1100, 113.6000],
            'Pakusari'     => [-8.1600, 113.7500],
            'Patrang'      => [-8.1450, 113.7000],
            'Puger'        => [-8.3500, 113.4700],
            'Rambipuji'    => [-8.2200, 113.6000],
            'Semboro'      => [-8.2000, 113.4900],
            'Silo'         => [-8.2800, 113.8300],
            'Sukorambi'    => [-8.1300, 113.6400],
            'Sukowono'     => [-8.0800, 113.8300],
            'Sumberbaru'   => [-8.1300, 113.4000],
            'Sumberjambe'  => [-8.0700, 113.8900],
            'Sumbersari'   => [-8.1700, 113.7150],
            'Tanggul'      => [-8.1640, 113.4520],
            'Tempurejo'    => [-8.3800, 113.7800],
            'Umbulsari'    => [-8.2800, 113.4600],
            'Wuluhan'      => [-8.3200, 113.5600],
        ];

        foreach ($subdistricts as $name => [$lat, $lng]) {
            $normalizedName = strtolower(str_replace(' ', '', $name));

            $existing = SubDistrict::all()->first(
                fn ($item) =>
                    strtolower(str_replace(' ', '', $item->name))
                    === $normalizedName
            );

            if (!$existing) {
                SubDistrict::create([
                    'name'             => $name,
                    'center_latitude'  => $lat,
                    'center_longitude' => $lng,
                ]);
            } else {
                $existing->update([
                    'name'             => $name,
                    'center_latitude'  => $lat,
                    'center_longitude' => $lng,
                ]);
            }
        }
    }
}