<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Proses Login sesuai pembagian privilege (Admin, Petugas, Peminjam)
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'Username' => 'required',
            'Password' => 'required',
        ]);

        // Mencari user berdasarkan Username (sesuai Gambar Kerja)
        $user = User::where('Username', $request->Username)->first();

        if ($user && Hash::check($request->Password, $user->Password)) {
            // Cek status verifikasi (Khawatir jika ada akun yang dinonaktifkan Admin)
            if (!$user->is_verified) {
                return back()->with('error', 'Akun Anda belum aktif atau belum di-ACC oleh Admin.');
            }

            Auth::login($user);
            $request->session()->regenerate();

            // Pengalihan halaman berdasarkan Role
            if ($user->role === 'admin' || $user->role === 'petugas') {
                return redirect()->intended('/dashboard');
            }
            return redirect()->intended('/home');
        }

        return back()->with('error', 'Username atau Password salah.');
    }

    // Menampilkan halaman register
    public function showRegister()
    {
        return view('auth.register');
    }

    // Proses Register khusus untuk Peminjam (Publik)
    public function register(Request $request)
    {
        $request->validate([
            'Username' => 'required|unique:users,Username',
            'Password' => 'required|min:8',
            'Email' => 'required|email|unique:users,Email',
            'NamaLengkap' => 'required',
            'Alamat' => 'required',
            // Role sudah di-set hidden di form, tapi kita validasi lagi agar aman
            'role' => 'required|in:peminjam', 
        ]);

        User::create([
            'Username' => $request->Username,
            'Password' => Hash::make($request->Password),
            'Email' => $request->Email,
            'NamaLengkap' => $request->NamaLengkap,
            'Alamat' => $request->Alamat,
            'role' => 'peminjam',
            'is_verified' => true, // Peminjam otomatis aktif
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil. Silakan login menggunakan akun Peminjam Anda.');
    }

    // Proses Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}