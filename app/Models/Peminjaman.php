<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';
    protected $primaryKey = 'PeminjamanID';

    // Kolom-kolom ini WAJIB didaftarkan agar bisa diisi (Mass Assignment)
    protected $fillable = [
        'UserID', 
        'BukuID', 
        'TanggalPeminjaman', 
        'TanggalPengembalian', 
        'StatusPeminjaman'
    ];

    /**
     * Relasi ke User
     * PERBAIKAN: Hubungkan 'UserID' di tabel peminjaman ke 'UserID' di tabel users
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'UserID', 'UserID');
    }

    /**
     * Relasi ke Buku
     */
    public function buku()
    {
        return $this->belongsTo(Buku::class, 'BukuID', 'BukuID');
    }
}