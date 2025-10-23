<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    public $timestamps = true;

    public $fillable = [
        'judul',
        'deskripsi',
        'jenis_buku',
        'stok_buku',
        'kondisi_buku',
        'gambar'
    ];
}
