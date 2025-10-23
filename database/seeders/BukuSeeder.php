<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Buku::create([
            'judul' => 'Belajar Laravel',
            'deskripsi' => 'Buku panduan untuk belajar framework Laravel dari dasar hingga mahir.',
            'jenis_buku' => 'Teknologi',
            'stok_buku' => '10',
            'kondisi_buku' => 'Baik',
            'gambar' => 'gambar/default.jpg', // Placeholder, bisa diganti dengan path gambar asli
        ]);

        Buku::create([
            'judul' => 'Matematika Dasar',
            'deskripsi' => 'Buku matematika untuk siswa SMA dengan penjelasan lengkap.',
            'jenis_buku' => 'Pendidikan',
            'stok_buku' => '5',
            'kondisi_buku' => 'Baik',
            'gambar' => 'gambar/default.jpg',
        ]);

        Buku::create([
            'judul' => 'Sejarah Indonesia',
            'deskripsi' => 'Buku sejarah Indonesia dari masa prasejarah hingga modern.',
            'jenis_buku' => 'Sejarah',
            'stok_buku' => '8',
            'kondisi_buku' => 'Baik',
            'gambar' => 'gambar/default.jpg',
        ]);
    }
}
