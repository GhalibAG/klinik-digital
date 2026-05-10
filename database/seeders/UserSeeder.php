<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Role Admin[cite: 1, 2]
        User::create([
            'name' => 'Administrator Klinik',
            'email' => 'admin@klinik.com',
            'phone' => '081100001111',
            'password' => Hash::make('password123'), // Passwordnya: password123
            'role' => 'admin',
        ]);

        // 2. Bikin Akun Dokter 1
        User::create([
            'name' => 'dr. Ghalib Assiddiq',
            'email' => 'dokter1@klinik.com',
            'phone' => '082200002222',
            'password' => Hash::make('password123'),
            'role' => 'dokter',
        ]);
        // Role Pasien[cite: 2]
        User::create([
            'name' => 'Pasien Tester',
            'email' => 'pasien@klinik.com',
            'password' => Hash::make('password123'),
            'role' => 'pasien',
        ]);
    }
}
