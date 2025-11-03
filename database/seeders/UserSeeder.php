<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Staff PPIC',
                'email' => 'staff.ppic@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'unit' => 'ppic',
            ],
            [
                'name' => 'Manager Produksi',
                'email' => 'manager.produksi@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'unit' => 'produksi',
            ],
            [
                'name' => 'Staff Produksi',
                'email' => 'staff.produksi@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'unit' => 'produksi',
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
