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
      
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'gudadmin@gmail.com',
            'password' => 'gudangadmin123',
            'role' => 'admin_logistik',
        ]);

         User::factory()->create([
            'name' => 'Test User',
            'email' => 'pusdaladmin@gmail.com',
            'password' => 'pusdaladmin123',
            'role' => 'admin_pusdalop',
        ]);

        $this->call([
            SubDistrictSeeder::class,
            VillageSeeder::class,
            InfrastructureSeeder::class,
            // DisasterSeeder::class,
        ]);
    }
}
