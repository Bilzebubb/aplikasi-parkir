<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Area;
use App\Models\Tarif;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'nama_lengkap' => 'Irsyad Maulana',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'status_aktif' => true,
        ]);

        User::create([
            'nama_lengkap' => 'Muhammad Agung',
            'username'=> 'petugas',
            'password' => Hash::make('petugas123'),
            'role' => 'petugas',
            'status_aktif' => true,
        ]);

        User::create([
            'nama_lengkap' => 'Stella Febrian N',
            'username' => 'owner',
            'password' => Hash::make('owner123'),
            'role' => 'owner',
            'status_aktif' => true,
        ]);

        Tarif::create(['jenis_kendaraan' => 'motor', 'tarif_per_jam' => 2000]);
        Tarif::create(['jenis_kendaraan' => 'mobil', 'tarif_per_jam' => 5000]);

        Area::create(['nama_area' => 'Lantai 1', 'kapasitas' => 50, 'terisi' => 0, 'kapasitas_motor' => 30, 'kapasitas_mobil' => 20, 'terisi_motor' => 0, 'terisi_mobil' => 0]);
    }
}