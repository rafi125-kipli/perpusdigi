<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'buku';
    protected $primaryKey = 'BukuID';

    protected $fillable = [
        'Judul',
        'Penulis',
        'Penerbit',
        'TahunTerbit',
        'Stok',
    ];

    /**
     * Relasi ke kategori (Many to Many)
     * Menggunakan tabel pivot 'kategoribuku_relasi'
     */
    public function kategori()
    {
        // Pastikan model 'Kategori' juga menggunakan primaryKey 'KategoriID'
        return $this->belongsToMany(Kategori::class, 'kategoribuku_relasi', 'BukuID', 'KategoriID');
    }

    /**
     * Relasi ke ulasan (One to Many)
     * Menggunakan foreign key 'BukuID'
     */
    public function ulasan()
    {
        return $this->hasMany(UlasanBuku::class, 'BukuID', 'BukuID');
    }
}