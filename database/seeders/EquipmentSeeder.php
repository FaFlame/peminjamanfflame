<?php

namespace Database\Seeders;

use App\Models\Equipment;
use Illuminate\Database\Seeder;

class EquipmentSeeder extends Seeder
{
    public function run(): void
    {
        $equipments = [
            [
                'nama_alat'  => 'Laptop Asus VivoBook',
                'kode_alat'  => 'LPT-001',
                'stok'       => 10,
                'deskripsi'  => 'Laptop untuk kegiatan praktikum siswa.',
            ],
            [
                'nama_alat'  => 'Raspberry Pi 4',
                'kode_alat'  => 'RPI-001',
                'stok'       => 5,
                'deskripsi'  => 'Komputer mini untuk proyek IoT.',
            ],
            [
                'nama_alat'  => 'Arduino Uno',
                'kode_alat'  => 'ARD-001',
                'stok'       => 15,
                'deskripsi'  => 'Mikrokontroler untuk praktikum elektronika.',
            ],
            [
                'nama_alat'  => 'Kabel LAN Cat6',
                'kode_alat'  => 'KBL-001',
                'stok'       => 20,
                'deskripsi'  => 'Kabel jaringan untuk praktikum jaringan.',
            ],
            [
                'nama_alat'  => 'Switch Managed 8 Port',
                'kode_alat'  => 'SWT-001',
                'stok'       => 3,
                'deskripsi'  => 'Switch jaringan untuk lab networking.',
            ],
            [
                'nama_alat'  => 'Multimeter Digital',
                'kode_alat'  => 'MLT-001',
                'stok'       => 8,
                'deskripsi'  => 'Alat ukur listrik digital.',
            ],
        ];

        foreach ($equipments as $equipment) {
            Equipment::create($equipment);
        }
    }
}
