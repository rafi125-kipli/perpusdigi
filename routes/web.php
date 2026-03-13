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

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('checkrole:admin,petugas')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
        
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');

        Route::get('/ulasan-pelanggan', [BukuController::class, 'ulasan'])->name('buku.ulasan');
        Route::delete('/ulasan-pelanggan/{id}', [BukuController::class, 'destroyUlasan'])->name('ulasan.destroy');

        Route::prefix('peminjaman')->group(function () {
            Route::get('/', [PeminjamanController::class, 'index'])->name('peminjaman.index');
            Route::get('/tambah', [PeminjamanController::class, 'create'])->name('peminjaman.create');
            Route::post('/simpan', [PeminjamanController::class, 'store'])->name('peminjaman.store');
            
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

    Route::middleware('checkrole:peminjam')->group(function () {
        Route::get('/home', function () {
            $buku = \App\Models\Buku::with(['kategori', 'ulasan'])->get();
            $peminjaman = \App\Models\Peminjaman::where('UserID', Auth::id())->get();
            return view('home', compact('buku', 'peminjaman'));
        })->name('home');

        Route::get('/pinjaman-saya', [PeminjamanController::class, 'userIndex'])->name('peminjaman.user');

        Route::post('/pinjam/{id}', [PeminjamanController::class, 'storeUser'])->name('pinjam.buku');
        
        Route::get('/koleksi', [KoleksiController::class, 'index'])->name('koleksi.index');
        Route::post('/koleksi/tambah', [KoleksiController::class, 'store'])->name('koleksi.store');
        Route::delete('/koleksi/{id}', [KoleksiController::class, 'destroy'])->name('koleksi.destroy');

        Route::post('/ulasan/kirim', [KoleksiController::class, 'ulasan'])->name('ulasan.store');
    });
});