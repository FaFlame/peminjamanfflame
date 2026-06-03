<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Peminjam;

class PeminjamSeeder extends Seeder
{
    public function run(): void
    {
        Peminjam::insert([
            [
                'nama_peminjam' => 'Admin TEFA',
                'kelas'         => '-',
                'jurusan'       => '-',
                'no_hp'         => '081111111111',
                'email'         => 'admin@tefa.com',
                'password'      => Hash::make('admin123'),
                'role'          => 'admin',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'nama_peminjam' => 'Ahmad Fauzan',
                'kelas'         => 'XI PPLG 1',
                'jurusan'       => 'PPLG',
                'no_hp'         => '081234567891',
                'email'         => 'ahmad@tefa.com',
                'password'      => Hash::make('password'),
                'role'          => 'user',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'nama_peminjam' => 'Rizky Pratama',
                'kelas'         => 'XI PPLG 2',
                'jurusan'       => 'PPLG',
                'no_hp'         => '081234567892',
                'email'         => 'rizky@tefa.com',
                'password'      => Hash::make('password'),
                'role'          => 'user',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'nama_peminjam' => 'Dinda Putri',
                'kelas'         => 'XI PPLG 1',
                'jurusan'       => 'PPLG',
                'no_hp'         => '081234567893',
                'email'         => 'dinda@tefa.com',
                'password'      => Hash::make('password'),
                'role'          => 'user',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
        ]);
    }
}
