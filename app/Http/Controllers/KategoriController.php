<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    /**
     * Tampilkan semua kategori
     */
    public function index()
    {
        $kategori = Kategori::all();
        return view('kategori.index', compact('kategori'));
    }

    /**
     * Simpan kategori baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'NamaKategori' => 'required|unique:kategoribuku,NamaKategori'
        ]);

        Kategori::create([
            'NamaKategori' => $request->NamaKategori
        ]);

        return back()->with('success', 'Kategori berhasil ditambahkan!');
    }

    /**
     * Update kategori (Fitur yang kamu tanyakan)
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'NamaKategori' => 'required'
        ]);

        $kategori = Kategori::findOrFail($id);
        $kategori->update([
            'NamaKategori' => $request->NamaKategori
        ]);

        return back()->with('success', 'Kategori berhasil diperbarui!');
    }

    /**
     * Hapus kategori
     */
    public function destroy($id)
    {
        $kategori = Kategori::findOrFail($id);
        
        // Cek apakah kategori masih dipakai di buku (opsional tapi disarankan)
        if ($kategori->bukus()->count() > 0) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih digunakan oleh beberapa buku!');
        }

        $kategori->delete();
        return back()->with('success', 'Kategori berhasil dihapus!');
    }
}