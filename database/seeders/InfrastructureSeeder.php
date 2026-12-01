<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InfrastructureSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $data = [
            ['name' => 'Pendidikan',       'category' => 'pendidikan'],
            ['name' => 'Kantor',           'category' => 'pemerintahan'],
            ['name' => 'Kesehatan',        'category' => 'kesehatan'],
            ['name' => 'Ibadah',           'category' => 'ibadah'],
            ['name' => 'Jembatan',         'category' => 'transportasi'],
            ['name' => 'Jalan',            'category' => 'transportasi'],
            // ['name' => 'Dinding Penahan',  'category' => 'pengairan'],
            // ['name' => 'Tanggul',          'category' => 'pengairan'],
            // ['name' => 'Irigasi',          'category' => 'pengairan'],
        ];

        foreach ($data as $row) {
            DB::table('infrastructures')->updateOrInsert(
                ['name' => $row['name']],
                [
                    'category'   => $row['category'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}
