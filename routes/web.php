<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\KoleksiController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// --- REDIRECT UTAMA ---
Route::get('/', function () {
    return redirect('/login');
});

// --- RUTE GUEST (BELUM LOGIN) ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// --- RUTE AUTH (SUDAH LOGIN) ---
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // --- GRUP AKSES ADMIN & PETUGAS ---
    Route::middleware('checkrole:admin,petugas')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
        
        // Fitur Laporan
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');

        // Fitur Ulasan Buku
        Route::get('/ulasan-pelanggan', [BukuController::class, 'ulasan'])->name('buku.ulasan');
        Route::delete('/ulasan-pelanggan/{id}', [BukuController::class, 'destroyUlasan'])->name('ulasan.destroy');

        // Fitur Transaksi Peminjaman (Sisi Admin/Petugas)
        Route::prefix('peminjaman')->group(function () {
            Route::get('/', [PeminjamanController::class, 'index'])->name('peminjaman.index');
            Route::get('/tambah', [PeminjamanController::class, 'create'])->name('peminjaman.create');
            Route::post('/simpan', [PeminjamanController::class, 'store'])->name('peminjaman.store');
            
            // FITUR BARU: Approve Pinjaman dari User
            Route::post('/approve/{id}', [PeminjamanController::class, 'approve'])->name('peminjaman.approve');
            
            Route::get('/{id}/edit', [PeminjamanController::class, 'edit'])->name('peminjaman.edit');
            Route::put('/update/{id}', [PeminjamanController::class, 'update'])->name('peminjaman.update');
            Route::delete('/hapus/{id}', [PeminjamanController::class, 'destroy'])->name('peminjaman.destroy');
        });

        Route::resource('buku', BukuController::class);
        Route::resource('kategori', KategoriController::class);

        Route::middleware('checkrole:admin')->group(function () {
            Route::get('/petugas', [AdminController::class, 'indexPetugas'])->name('petugas.index');
            Route::post('/petugas', [AdminController::class, 'storePetugas'])->name('petugas.store');
            Route::delete('/petugas/{id}', [AdminController::class, 'destroyPetugas'])->name('petugas.destroy');
        });
    });

    // --- GRUP AKSES PEMINJAM (SISWA) ---
    Route::middleware('checkrole:peminjam')->group(function () {
        // Halaman Utama User (Katalog)
        Route::get('/home', function () {
            // Tampilkan semua buku (stok 0 tetap tampil agar user bisa melihat info, 
            // tapi tombol pinjam nanti diatur di view)
            $buku = \App\Models\Buku::with(['kategori', 'ulasan'])->get();
            $peminjaman = \App\Models\Peminjaman::where('UserID', Auth::id())->get();
            return view('home', compact('buku', 'peminjaman'));
        })->name('home');

        Route::get('/pinjaman-saya', [PeminjamanController::class, 'userIndex'])->name('peminjaman.user');

        // FITUR BARU: Arahkan pinjam ke PeminjamanController@storeUser (Status Pending)
        Route::post('/pinjam/{id}', [PeminjamanController::class, 'storeUser'])->name('pinjam.buku');
        
        Route::get('/koleksi', [KoleksiController::class, 'index'])->name('koleksi.index');
        Route::post('/koleksi/tambah', [KoleksiController::class, 'store'])->name('koleksi.store');
        Route::delete('/koleksi/{id}', [KoleksiController::class, 'destroy'])->name('koleksi.destroy');
        
        // Perbaikan: Gunakan KoleksiController@ulasan sesuai kodingan lama kamu
        Route::post('/ulasan/kirim', [KoleksiController::class, 'ulasan'])->name('ulasan.store');
    });
});