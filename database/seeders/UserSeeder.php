<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'nama_lengkap' => 'Admin Kento',
            'email' => 'admin@gmail.com',
            'telephone' => '085604325919',
            'password' => Hash::make('11223344'),
            'role' => 'admin',
        ]);

        User::create([
            'nama_lengkap' => 'Guru Ahmad',
            'email' => 'guru@gmail.com',
            'telephone' => '081234567890',
            'password' => Hash::make('11223344'),
            'role' => 'guru',
        ]);

        User::create([
            'nama_lengkap' => 'Siswa Budi',
            'email' => 'siswa@gmail.com',
            'telephone' => '089876543210',
            'kelas' => 'XII RPL',
            'password' => Hash::make('11223344'),
            'role' => 'siswa',
        ]);
    }
}
