<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $fillable = [
        'judul',
        'penulis',
        'tahun_terbit',
        'kategori',
        'stok',
        'deskripsi',
    ];

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }

    public function isAvailable()
    {
        return $this->stok > $this->peminjaman()->where('status', 'dipinjam')->count();
    }
}
