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

    public function kategori()
    {
        return $this->belongsToMany(Kategori::class, 'kategoribuku_relasi', 'BukuID', 'KategoriID');
    }

    public function ulasan()
    {
        return $this->hasMany(UlasanBuku::class, 'BukuID', 'BukuID');
    }
}