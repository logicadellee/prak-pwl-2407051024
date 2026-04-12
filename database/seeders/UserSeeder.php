<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\UserModel;
use App\Models\Kelas;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $kelasA = Kelas::where('nama_kelas', 'A')->first();
        $kelasB = Kelas::where('nama_kelas', 'B')->first();

        $dosen = UserModel::firstOrCreate(
            ['npm' => '1234567890'],
            [
                'name' => 'DosenIlkomp',
                'email' => 'dosen@example.com',
                'password' => bcrypt('password123'),
                'kelas_id' => $kelasB->id,
            ]
        );
        $dosen->assignRole('dosen');

        $mahasiswa = UserModel::firstOrCreate(
            ['npm' => '1234567891'],
            [
                'name' => 'MahasiswaIlkomp',
                'email' => 'mahasiswa@example.com',
                'password' => bcrypt('password123'),
                'kelas_id' => $kelasA->id,
            ]
        );
        $mahasiswa->assignRole('mahasiswa');

        UserModel::firstOrCreate(
            ['npm' => '2407051024'],
            [
                'name' => 'adel',
                'email' => 'adel@example.com',
                'password' => bcrypt('password123'),
                'kelas_id' => $kelasA->id,
            ]
        );
    }
}