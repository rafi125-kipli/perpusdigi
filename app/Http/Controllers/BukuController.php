<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\UlasanBuku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BukuController extends Controller
{
    /**
     * Menampilkan daftar buku untuk Admin
     */
    public function index()
    {
        $buku = Buku::with('kategori')->get();
        $kategori = Kategori::all();
        return view('buku.index', compact('buku', 'kategori'));
    }

    /**
     * Menampilkan form tambah buku
     */
    public function create()
    {
        $kategori = Kategori::all();
        return view('buku.create', compact('kategori'));
    }

    /**
     * Menyimpan data buku baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'Judul' => 'required',
            'Penulis' => 'required',
            'Penerbit' => 'required',
            'TahunTerbit' => 'required|numeric',
            'Stok' => 'required|numeric|min:0',
            'KategoriID' => 'required|array',
        ]);

        $buku = Buku::create($request->except('KategoriID'));

        if ($request->has('KategoriID')) {
            $buku->kategori()->sync($request->KategoriID);
        }

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit buku
     */
    public function edit($id)
    {
        $buku = Buku::with('kategori')->findOrFail($id);
        $kategori = Kategori::all();

        // Ambil hanya ID kategori yang sudah dimiliki buku ini
        $selectedKategori = $buku->kategori->pluck('KategoriID')->toArray();

        return view('buku.edit', compact('buku', 'kategori', 'selectedKategori'));
    }

    /**
     * Memperbarui data buku
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'Judul' => 'required',
            'Penulis' => 'required',
            'Penerbit' => 'required',
            'TahunTerbit' => 'required|numeric',
            'Stok' => 'required|numeric|min:0',
            'KategoriID' => 'required|array',
        ]);

        $buku = Buku::findOrFail($id);
        $buku->update($request->except('KategoriID'));

        if ($request->has('KategoriID')) {
            $buku->kategori()->sync($request->KategoriID);
        }

        return redirect()->route('buku.index')->with('success', 'Data buku berhasil diperbarui!');
    }

    /**
     * Menghapus buku
     */
    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);
        $buku->kategori()->detach();
        $buku->delete();

        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus!');
    }

    /**
     * Fungsi Peminjaman untuk User
     */
    public function pinjamBuku($id)
    {
        $buku = Buku::findOrFail($id);

        if ($buku->Stok > 0) {
            Peminjaman::create([
                'UserID' => Auth::id(),
                'BukuID' => $buku->BukuID,
                'TanggalPeminjaman' => now()->toDateString(),
                'TanggalPengembalian' => now()->addDays(7)->toDateString(),
                'StatusPeminjaman' => 'Dipinjam',
            ]);

            $buku->decrement('Stok');
            return redirect()->route('home')->with('success', 'Buku berhasil dipinjam!');
        }
        return redirect()->route('home')->with('error', 'Stok habis!');
    }

    /**
     * Fitur Moderasi Ulasan untuk Admin
     */
    public function ulasan()
    {
        $ulasan = UlasanBuku::with(['user', 'buku'])->latest()->get();
        return view('buku.ulasan', compact('ulasan'));
    }

    public function destroyUlasan($id)
    {
        $ulasan = UlasanBuku::findOrFail($id);
        $ulasan->delete();

        return redirect()->route('buku.ulasan')->with('success', 'Ulasan berhasil dihapus!');
    }
}
