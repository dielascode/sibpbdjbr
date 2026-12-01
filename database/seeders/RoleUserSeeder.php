<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleUserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Super Admin',     'email' => 'superadmin@sibpbd.test', 'role' => 'super_admin'],
            ['name' => 'Admin Pusdalop',  'email' => 'pusdalop@sibpbd.test',   'role' => 'admin_pusdalop'],
            ['name' => 'Admin Prabencana','email' => 'praben@sibpbd.test',     'role' => 'admin_praben'],
            ['name' => 'Admin Logistik',  'email' => 'logistik@sibpbd.test',   'role' => 'admin_logistik'],
            ['name' => 'Kepala Divisi Prabencana', 'email' => 'kepala.prabencana@sibpbd.test', 'role' => 'kepala_prabencana',],
            ['name' => 'Kepala Divisi Pusdalops', 'email' => 'kepala.pusdalop@sibpbd.test', 'role' => 'kepala_pusdalop',],
            ['name' => 'Kepala Divisi Logistik', 'email' => 'kepala.logistik@sibpbd.test', 'role' => 'kepala_logistik',],
            ['name' => 'Petugas TRC', 'email' => 'trc@sibpbd.test', 'role' => 'trc']
        ];

        foreach ($users as $u) {
            User::updateOrCreate(
                ['email' => $u['email']],
                [
                    'name'         => $u['name'],
                    'password'     => Hash::make('password123'),
                    'role'         => $u['role'],
                    'phone_number' => '080000000000',
                    'position'     => $u['name'],
                ]
            );
        }
    }
}