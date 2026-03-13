<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{

    public function run(): void
    {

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