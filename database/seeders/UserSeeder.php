<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'username' => 'admin',
            'email' => 'admin@kampus.ac.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'nama_lengkap' => 'Administrator SAKTI',
            'nim_nip' => 'ADM001'
        ]);

        User::create([
            'username' => 'mahasiswa1',
            'email' => 'mahasiswa1@kampus.ac.id',
            'password' => Hash::make('mhs123'),
            'role' => 'mahasiswa',
            'nama_lengkap' => 'Budi Santoso',
            'nim_nip' => '21001001'
        ]);

        User::create([
            'username' => 'dosen1',
            'email' => 'dosen1@kampus.ac.id',
            'password' => Hash::make('dsn123'),
            'role' => 'dosen',
            'nama_lengkap' => 'Dr. Siti Nurhaliza',
            'nim_nip' => 'NIP001'
        ]);
    }
}
