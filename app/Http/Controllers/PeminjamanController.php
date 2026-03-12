<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    /**
     * Tampilkan semua riwayat peminjaman (Admin & Petugas)
     */
    public function index()
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])->latest()->get();
        
        foreach ($peminjaman as $item) {
            $item->denda_estimasi = 0;
            if ($item->StatusPeminjaman == 'Dipinjam') {
                $tenggat = Carbon::parse($item->TanggalPengembalian);
                $hariIni = Carbon::now();

                if ($hariIni->gt($tenggat)) {
                    $item->denda_estimasi = $hariIni->diffInDays($tenggat) * 1000; 
                }
            }
        }

        return view('peminjaman.index', compact('peminjaman'));
    }

    /**
     * Tampilkan riwayat peminjaman khusus untuk User login
     */
    public function userIndex()
    {
        $peminjaman = Peminjaman::with('buku')
            ->where('UserID', Auth::id())
            ->latest()
            ->get();

        foreach ($peminjaman as $item) {
            $item->denda_estimasi = 0;
            if ($item->StatusPeminjaman == 'Dipinjam') {
                $tenggat = Carbon::parse($item->TanggalPengembalian);
                $hariIni = Carbon::now();

                if ($hariIni->gt($tenggat)) {
                    $item->denda_estimasi = $hariIni->diffInDays($tenggat) * 1000; 
                }
            }
        }

        return view('user.peminjaman', compact('peminjaman'));
    }

    /**
     * FUNGSI BARU: User mengajukan pinjaman (Status Pending)
     */
    public function storeUser(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        if ($buku->Stok <= 0) {
            return redirect()->back()->with('error', 'Maaf, stok buku sedang habis.');
        }

        // Cek apakah user sudah punya pinjaman/pengajuan aktif untuk buku ini
        $cek = Peminjaman::where('UserID', Auth::id())
            ->where('BukuID', $id)
            ->whereIn('StatusPeminjaman', ['Pending', 'Dipinjam'])
            ->first();

        if ($cek) {
            return redirect()->back()->with('error', 'Anda sudah mengajukan atau sedang meminjam buku ini.');
        }

        Peminjaman::create([
            'UserID' => Auth::id(),
            'BukuID' => $id,
            'TanggalPeminjaman' => now()->toDateString(),
            'TanggalPengembalian' => now()->addDays(3)->toDateString(),
            'StatusPeminjaman' => 'Pending',
            'Denda' => 0
        ]);

        return redirect()->back()->with('success', 'Permintaan pinjam berhasil dikirim. Menunggu konfirmasi petugas.');
    }

    /**
     * FUNGSI BARU: Admin/Petugas menyetujui pinjaman
     */
    public function approve($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $buku = Buku::findOrFail($peminjaman->BukuID);

        if ($buku->Stok <= 0) {
            return redirect()->back()->with('error', 'Gagal menyetujui, stok buku habis.');
        }

        $peminjaman->update([
            'StatusPeminjaman' => 'Dipinjam'
        ]);

        // Stok baru berkurang setelah di-ACC
        $buku->decrement('Stok');

        return redirect()->back()->with('success', 'Peminjaman berhasil disetujui.');
    }

    public function create()
    {
        $buku = Buku::where('Stok', '>', 0)->get();
        $user = User::where('role', 'peminjam')->get();
        return view('peminjaman.create', compact('buku', 'user'));
    }

    /**
     * Simpan transaksi pinjam oleh Admin (Langsung Dipinjam)
     */
    public function store(Request $request)
    {
        $request->validate([
            'UserID' => 'required',
            'BukuID' => 'required',
            'TanggalPeminjaman' => 'required|date',
        ]);

        $buku = Buku::findOrFail($request->BukuID);
        
        if ($buku->Stok <= 0) {
            return redirect()->back()->with('error', 'Stok buku sudah habis.');
        }

        $tanggalPinjam = Carbon::parse($request->TanggalPeminjaman);
        $tenggatKembali = $tanggalPinjam->copy()->addDays(3)->format('Y-m-d');

        Peminjaman::create([
            'UserID' => $request->UserID,
            'BukuID' => $request->BukuID,
            'TanggalPeminjaman' => $request->TanggalPeminjaman,
            'TanggalPengembalian' => $tenggatKembali, 
            'StatusPeminjaman' => 'Dipinjam',
            'Denda' => 0 
        ]);

        $buku->decrement('Stok');

        return redirect()->route('peminjaman.index')->with('success', 'Berhasil mencatat peminjaman.');
    }

    public function edit($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $buku = Buku::all();
        $user = User::where('role', 'peminjam')->get();
        return view('peminjaman.edit', compact('peminjaman', 'buku', 'user'));
    }

    public function update(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($request->StatusPeminjaman == 'Dikembalikan') {
            $tenggat = Carbon::parse($peminjaman->TanggalPengembalian);
            $tglKembaliAsli = Carbon::now();
            $dendaFinal = 0;

            if ($tglKembaliAsli->gt($tenggat)) {
                $dendaFinal = $tglKembaliAsli->diffInDays($tenggat) * 1000;
            }

            $peminjaman->update([
                'TanggalPengembalian' => $tglKembaliAsli->toDateString(), 
                'StatusPeminjaman' => 'Dikembalikan',
                'Denda' => $dendaFinal 
            ]);

            Buku::where('BukuID', $peminjaman->BukuID)->increment('Stok');

            return redirect()->route('peminjaman.index')->with('success', 'Buku telah dikembalikan.');
        }

        $peminjaman->update($request->all());
        return redirect()->route('peminjaman.index')->with('success', 'Data diperbarui.');
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        // Jika dihapus saat status masih Dipinjam, kembalikan stok
        if ($peminjaman->StatusPeminjaman == 'Dipinjam') {
            Buku::where('BukuID', $peminjaman->BukuID)->increment('Stok');
        }
        $peminjaman->delete();
        return redirect()->route('peminjaman.index')->with('success', 'Data berhasil dihapus.');
    }
}