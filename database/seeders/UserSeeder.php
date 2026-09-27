<?php

namespace database\Seeder;

use Illuminate\database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder Extends Seeder {
    public function run():void {
        User::create([
            'name'=>'Super Admin',
            'email'=>'superadmin@gmail',
            'password'=>Hash::make('superadmin123'),
        ]);

        User::create([
            'name'=>'Admin Pusdalop',
            'email'=>'pusdaladmin@gmail',
            'password'=>Hash::make('pusdalopsadmin123'),
        ]);

        User::create([
            'name'=>'Admin Prabencana',
            'email'=>'prabenadmin@gmail',
            'password'=>Hash::make('prabencanaadmin123'),
        ]);

        User::create([
            'name'=>'Admin Gudang',
            'email'=>'gudadmin@gmail',
            'password'=>Hash::make('gudangadmin123'),
        ]);
    }
}