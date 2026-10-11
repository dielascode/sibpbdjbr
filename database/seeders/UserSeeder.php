<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@gmail.com',
            'password' => Hash::make('superadmin123'),
            'role' => 'super_admin',
        ]);

        User::create([
            'name' => 'Admin Pusdalop',
            'email' => 'pusdaladmin@gmail.com',
            'password' => Hash::make('pusdalopsadmin123'),
            'role' => 'admin_pusdalop',
        ]);

        User::create([
            'name' => 'Admin Prabencana',
            'email' => 'prabenadmin@gmail.com',
            'password' => Hash::make('prabencanaadmin123'),
            'role' => 'admin_praben',
        ]);

        User::create([
            'name' => 'Admin Gudang',
            'email' => 'gudangdmin@gmail.com',
            'password' => Hash::make('gudangadmin123'),
            'role' => 'admin_gudang',
        ]);
    }
}
