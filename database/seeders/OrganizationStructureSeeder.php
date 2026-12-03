<?php

namespace Database\Seeders;

use App\Models\OrganizationStructure;
use Illuminate\Database\Seeder;

class OrganizationStructureSeeder extends Seeder
{
    public function run(): void
    {
        $structures = [
            [
                'tier' => OrganizationStructure::TIER_HEAD,
                'unit_name' => 'Kepala Badan (KABAN)',
                'position_title' => null,
                'official_name' => 'Nama Kaban BPBD Jember',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'tier' => OrganizationStructure::TIER_DIVISION,
                'unit_name' => 'Sekretariat',
                'position_title' => 'Sekretaris Badan',
                'official_name' => 'Nama Sekretaris',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'tier' => OrganizationStructure::TIER_DIVISION,
                'unit_name' => 'Bidang 1',
                'position_title' => 'Bidang Pencegahan & Kesiapsiagaan',
                'official_name' => 'Nama Kabid 1',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'tier' => OrganizationStructure::TIER_DIVISION,
                'unit_name' => 'Bidang 2',
                'position_title' => 'Bidang Kedaruratan & Logistik',
                'official_name' => 'Nama Kabid 2',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'tier' => OrganizationStructure::TIER_DIVISION,
                'unit_name' => 'Bidang 3',
                'position_title' => 'Bidang Rehabilitasi & Rekonstruksi',
                'official_name' => 'Nama Kabid 3',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($structures as $item) {
            OrganizationStructure::updateOrCreate(
                ['tier' => $item['tier'], 'unit_name' => $item['unit_name']],
                $item
            );
        }
    }
}
