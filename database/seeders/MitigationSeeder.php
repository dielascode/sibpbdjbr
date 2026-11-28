<?php

namespace Database\Seeders;

use App\Models\Mitigation;
use Illuminate\Database\Seeder;

class MitigationSeeder extends Seeder
{
    public function run(): void
    {
        $json = json_decode(file_get_contents(resource_path('data/informasi.json')), true);

        foreach ($json['disasters'] as $i => $x) {
            Mitigation::updateOrCreate(
                ['slug' => $x['slug']],
                [
                    'name' => $x['name'],
                    'lead' => $x['lead'] ?? null,
                    'photo' => $x['photo'] ?? null,
                    'sort_order' => $i + 1,
                    'stages' => $x['stages'] ?? [],
                    'tips_title' => $x['tips']['title'] ?? null,
                    'tips_poster' => $x['tips']['poster'] ?? null,
                    'tips_groups' => $x['tips']['groups'] ?? [],
                ]
            );
        }
    }
}