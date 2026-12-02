<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Superadmin utama
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => 'admin@tatausaha.com',
                'password' => 'Admin12345',
                'role' => 'superadmin',
            ]
        );

        // Admin Yola
        User::firstOrCreate(
            ['username' => 'yola'],
            [
                'name' => 'Yola',
                'email' => null,
                'password' => 'Yola12345',
                'role' => 'admin',
            ]
        );

        // Admin Riza
        User::firstOrCreate(
            ['username' => 'riza'],
            [
                'name' => 'Riza',
                'email' => null,
                'password' => 'Riza12345',
                'role' => 'admin',
            ]
        );

        // Petugas
        User::firstOrCreate(
            ['username' => 'petugas'],
            [
                'name' => 'Petugas Tata Usaha',
                'email' => null,
                'password' => 'Petugas12345',
                'role' => 'petugas',
            ]
        );
    }
}
