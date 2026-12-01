<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@gmail.com',
                'password' => 'superadmin123',
                'role' => 'super_admin',
            ],
            [
                'name' => 'Admin Pusdalop',
                'email' => 'pusdaladmin@gmail.com',
                'password' => 'pusdalopsadmin123',
                'role' => 'admin_pusdalop',
            ],
            [
                'name' => 'Admin Prabencana',
                'email' => 'prabenadmin@gmail.com',
                'password' => 'prabencanaadmin123',
                'role' => 'admin_praben',
            ],
            [
                'name' => 'Admin Gudang',
                'email' => 'gudangadmin@gmail.com',
                'password' => 'gudangadmin123',
                'role' => 'admin_gudang',
            ],
            [
                'name' => 'Admin Logistik',
                'email' => 'logistikadmin@gmail.com',
                'password' => 'logistikadmin123',
                'role' => 'admin_logistik',
            ],
            [
                'name' => 'Kepala Divisi Prabencana',
                'email' => 'kepala.prabencana@gmail.com',
                'password' => 'kepalaprabencana123',
                'role' => 'kepala_prabencana',
            ],
            [
                'name' => 'Kepala Divisi Pusdalops',
                'email' => 'kepala.pusdalop@gmail.com',
                'password' => 'kepalapusdalop123',
                'role' => 'kepala_pusdalop',
            ],
            [
                'name' => 'Kepala Divisi Logistik',
                'email' => 'kepala.logistik@gmail.com',
                'password' => 'kepalalogistik123',
                'role' => 'kepala_logistik',
            ],
            [
                'name' => 'Petugas TRC',
                'email' => 'trc@gmail.com',
                'password' => 'petugastrc123',
                'role' => 'trc',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make($user['password']),
                    'role' => $user['role'],
                    'phone_number' => '080000000000',
                    'position' => $user['name'],
                ]
            );
        }
    }
}
