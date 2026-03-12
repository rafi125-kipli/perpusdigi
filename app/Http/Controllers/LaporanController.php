<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Tampilan utama laporan di Dashboard Admin
     */
    public function index(Request $request)
    {
        // Mengambil data peminjaman beserta relasi user dan buku
        $query = Peminjaman::with(['user', 'buku']);

        // Filter berdasarkan tanggal jika diisi di form
        if ($request->tgl_mulai && $request->tgl_selesai) {
            $query->whereBetween('TanggalPeminjaman', [$request->tgl_mulai, $request->tgl_selesai]);
        }

        $laporan = $query->latest()->get();

        return view('laporan.index', compact('laporan'));
    }

    /**
     * Halaman khusus untuk print laporan (tanpa navbar)
     */
    public function cetak()
    {
        $laporan = Peminjaman::with(['user', 'buku'])->latest()->get();
        return view('laporan.cetak', compact('laporan'));
    }
}