<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Hapus atau beri komentar pada bagian User::factory() jika ada
        // User::factory(10)->create();

        // Membuat akun Admin pertama secara manual sesuai struktur Gambar Kerja
        User::create([
            'Username' => 'Rafi',
            'Password' => Hash::make('12345678'),
            'Email' => 'admin@perpus.com',
            'NamaLengkap' => 'Muhamad Rafi Zainia',
            'Alamat' => 'Kantor Perpustakaan Digital',
            'role' => 'admin',
            'is_verified' => true,
        ]);
    }
}