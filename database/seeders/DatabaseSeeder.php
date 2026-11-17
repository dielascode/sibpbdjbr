<?php

namespace Database\Seeders;

use App\Models\Disaster;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use UserSeeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
      
        

        $this->call([
            SubDistrictSeeder::class,
            VillageSeeder::class,
            InfrastructureSeeder::class,
            DisasterSeeder::class,
            RoleUserSeeder::class,
            LogCategoriesTableSeeder::class,
            StoragesTableSeeder::class,
        ]);
    }
}
