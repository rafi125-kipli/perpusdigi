<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\KoleksiPribadi;
use App\Models\UlasanBuku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KoleksiController extends Controller
{
    public function index()
    {
        $koleksi = KoleksiPribadi::with('buku.kategori')
            ->where('UserID', Auth::user()->UserID)
            ->get();
        return view('user.koleksi', compact('koleksi'));
    }

    public function store(Request $request)
    {
        $exists = KoleksiPribadi::where('UserID', Auth::user()->UserID)
            ->where('BukuID', $request->BukuID)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('info', 'Buku sudah ada di koleksi Anda.');
        }

        KoleksiPribadi::create([
            'UserID' => Auth::user()->UserID,
            'BukuID' => $request->BukuID,
        ]);

        return redirect()->back()->with('success', 'Berhasil menambahkan ke koleksi pribadi.');
    }

    public function destroy($id)
    {
        $koleksi = KoleksiPribadi::findOrFail($id);
        $koleksi->delete();
        return redirect()->back()->with('success', 'Buku dihapus dari koleksi.');
    }

    public function ulasan(Request $request)
    {
        $request->validate([
            'BukuID' => 'required',
            'Ulasan' => 'required',
            'Rating' => 'required|numeric|min:1|max:5',
        ]);

        UlasanBuku::create([
            'UserID' => Auth::user()->UserID,
            'BukuID' => $request->BukuID,
            'Ulasan' => $request->Ulasan,
            'Rating' => $request->Rating,
        ]);

        return redirect()->back()->with('success', 'Terima kasih atas ulasan Anda!');
    }
}