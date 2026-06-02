<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'nama'     => 'Administrator',
            'email'    => 'admin@lab.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Users / Peminjam
        $users = [
            ['nama' => 'Budi Santoso',   'email' => 'budi@lab.com'],
            ['nama' => 'Siti Rahayu',    'email' => 'siti@lab.com'],
            ['nama' => 'Ahmad Fauzi',    'email' => 'ahmad@lab.com'],
            ['nama' => 'Dewi Lestari',   'email' => 'dewi@lab.com'],
            ['nama' => 'Rizky Pratama',  'email' => 'rizky@lab.com'],
        ];

        foreach ($users as $user) {
            User::create([
                'nama'     => $user['nama'],
                'email'    => $user['email'],
                'password' => Hash::make('password'),
                'role'     => 'user',
            ]);
        }
    }
}
