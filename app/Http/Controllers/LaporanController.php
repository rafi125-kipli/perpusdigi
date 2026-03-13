<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['user', 'buku']);

        if ($request->tgl_mulai && $request->tgl_selesai) {
            $query->whereBetween('TanggalPeminjaman', [$request->tgl_mulai, $request->tgl_selesai]);
        }

        $laporan = $query->latest()->get();

        return view('laporan.index', compact('laporan'));
    }

    public function cetak()
    {
        $laporan = Peminjaman::with(['user', 'buku'])->latest()->get();
        return view('laporan.cetak', compact('laporan'));
    }
}