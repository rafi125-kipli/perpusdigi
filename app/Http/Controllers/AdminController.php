<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }

    public function indexPetugas()
    {
        $petugas = User::where('role', 'petugas')->get();
        return view('admin.petugas', compact('petugas'));
    }

    public function storePetugas(Request $request)
    {
        $request->validate([
            'Username' => 'required|unique:users,Username',
            'Password' => 'required|min:8',
            'Email' => 'required|email|unique:users,Email',
            'NamaLengkap' => 'required',
            'Alamat' => 'required',
        ]);

        User::create([
            'Username' => $request->Username,
            'Password' => Hash::make($request->Password),
            'Email' => $request->Email,
            'NamaLengkap' => $request->NamaLengkap,
            'Alamat' => $request->Alamat,
            'role' => 'petugas',
            'is_verified' => true, 
        ]);

        return back()->with('success', 'Petugas baru berhasil didaftarkan!');
    }

    public function destroyPetugas($id)
    {
        User::destroy($id);
        return back()->with('success', 'Akun petugas berhasil dihapus.');
    }
}