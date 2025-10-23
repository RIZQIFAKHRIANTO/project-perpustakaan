<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    const CREATED_AT = 'tanggal_pinjam';
    public $timestamps = false;
    protected $table='peminjaman';
    protected $fillable=[
        'user_id',
        'buku_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status',
        'status_approval',
        'tanggal_request',
        'tanggal_approval',
        'approved_by',
        'catatan_admin',
        'rating',
        'review',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'buku_id');
    }
}
