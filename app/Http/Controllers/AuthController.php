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

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'Username' => 'required',
            'Password' => 'required',
        ]);

        $user = User::where('Username', $request->Username)->first();

        if ($user && Hash::check($request->Password, $user->Password)) {

            if (!$user->is_verified) {
                return back()->with('error', 'Akun Anda belum aktif atau belum di-ACC oleh Admin.');
            }

            Auth::login($user);
            $request->session()->regenerate();

            if ($user->role === 'admin' || $user->role === 'petugas') {
                return redirect()->intended('/dashboard');
            }
            return redirect()->intended('/home');
        }

        return back()->with('error', 'Username atau Password salah.');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'Username' => 'required|unique:users,Username',
            'Password' => 'required|min:8',
            'Email' => 'required|email|unique:users,Email',
            'NamaLengkap' => 'required',
            'Alamat' => 'required',
            'role' => 'required|in:peminjam', 
        ]);

        User::create([
            'Username' => $request->Username,
            'Password' => Hash::make($request->Password),
            'Email' => $request->Email,
            'NamaLengkap' => $request->NamaLengkap,
            'Alamat' => $request->Alamat,
            'role' => 'peminjam',
            'is_verified' => true, 
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil. Silakan login menggunakan akun Peminjam Anda.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}