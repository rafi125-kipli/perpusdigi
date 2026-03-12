<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Menentukan Primary Key sesuai Gambar Kerja
    protected $primaryKey = 'UserID';

    /**
     * The attributes that are mass assignable.
     * Sesuai spesifikasi halaman 3 dokumen UKK
     */
    protected $fillable = [
        'Username',
        'Password',
        'Email',
        'NamaLengkap',
        'Alamat',
        'role',
        'is_verified',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'Password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'Password' => 'hashed',
            'is_verified' => 'boolean',
        ];
    }

    /**
     * Override method untuk memberitahu Laravel bahwa field password kita bernama 'Password' (P kapital)
     */
    public function getAuthPassword()
    {
        return $this->Password;
    }
}