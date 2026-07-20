<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Reza Saputra',
            'nik' => '1234567890',
            'email' => 'rezaza@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Karyawan
        User::create([
            'name' => 'Budi',
            'nik' => '0987654321',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'karyawan',
        ]);
    }
}
