<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Kategori;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        User::create([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Create Sample Siswa Users
        User::create([
            'username' => 'siswa1',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
            'nis' => '2024001',
            'kelas' => 'XII IPA 1',
        ]);

        User::create([
            'username' => 'siswa2',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
            'nis' => '2024002',
            'kelas' => 'XII IPA 2',
        ]);

        User::create([
            'username' => 'siswa3',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
            'nis' => '2024003',
            'kelas' => 'XII IPS 1',
        ]);

        // Create Kategori
        $kategoriList = [
            'Fasilitas Kelas',
            'Laboratorium',
            'Perpustakaan',
            'Kantin',
            'Toilet',
            'Lapangan Olahraga',
            'Parkir',
            'Mushola',
            'Aula',
            'Kebersihan',
            'Keamanan',
            'Lainnya',
        ];

        foreach ($kategoriList as $kategori) {
            Kategori::create([
                'ket_kategori' => $kategori,
            ]);
        }
    }
}
    