<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catat Pinjaman - Perpus Kita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F8FAFC; }
        .form-card { background: #ffffff; border-radius: 32px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05); }
        .input-focus:focus { border-color: #3b82f6; box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1); outline: none; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-2xl">
        <div class="mb-8">
            <a href="{{ route('peminjaman.index') }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-blue-600 transition-colors font-bold text-sm group">
                <i class="fas fa-arrow-left transition-transform group-hover:-translate-x-1"></i> Kembali ke Sirkulasi
            </a>
        </div>

        <div class="form-card overflow-hidden border border-slate-100">
            <div class="bg-slate-900 p-10 text-center relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-blue-600/10 rounded-full -mr-16 -mt-16 blur-2xl"></div>
                <div class="absolute bottom-0 left-0 w-24 h-24 bg-blue-600/10 rounded-full -ml-12 -mb-12 blur-2xl"></div>

                <div class="relative z-10">
                    <div class="w-16 h-16 bg-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-xl shadow-blue-900/40">
                        <i class="fas fa-plus text-white text-2xl"></i>
                    </div>
                    <h2 class="text-2xl font-extrabold text-white tracking-tight">Catat Peminjaman Baru</h2>
                    <p class="text-slate-400 text-sm mt-1">Pastikan data siswa dan ketersediaan buku sudah benar.</p>
                </div>
            </div>

            <div class="p-10">
                @if(session('error'))
                <div class="mb-8 bg-red-50 border border-red-100 text-red-600 px-6 py-4 rounded-2xl flex items-center gap-3 animate-pulse">
                    <i class="fas fa-exclamation-circle"></i>
                    <span class="font-bold text-sm">{{ session('error') }}</span>
                </div>
                @endif

                <form action="{{ route('peminjaman.store') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div class="space-y-2">
                        <label class="text-[11px] font-extrabold text-slate-400 uppercase tracking-widest ml-1">Nama Peminjam (Siswa)</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-user text-slate-400 text-sm"></i>
                            </div>
                            <select name="UserID" class="w-full pl-11 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-[20px] text-slate-700 font-semibold appearance-none input-focus transition-all" required>
                                <option value="" disabled selected>Pilih nama siswa...</option>
                                @foreach($user as $u)
                                    <option value="{{ $u->UserID }}">
                                        {{ $u->NamaLengkap }} — {{ $u->Username }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                <i class="fas fa-chevron-down text-slate-400 text-xs"></i>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[11px] font-extrabold text-slate-400 uppercase tracking-widest ml-1">Buku yang Dipinjam</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-book-reader text-slate-400 text-sm"></i>
                            </div>
                            <select name="BukuID" class="w-full pl-11 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-[20px] text-slate-700 font-semibold appearance-none input-focus transition-all" required>
                                <option value="" disabled selected>Pilih judul buku...</option>
                                @foreach($buku as $b)
                                    <option value="{{ $b->BukuID }}" {{ $b->Stok <= 0 ? 'disabled' : '' }}>
                                        {{ $b->Judul }} @if($b->Stok > 0) (Tersedia: {{ $b->Stok }}) @else (STOK HABIS) @endif
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                <i class="fas fa-chevron-down text-slate-400 text-xs"></i>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[11px] font-extrabold text-slate-400 uppercase tracking-widest ml-1">Tanggal Peminjaman</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-calendar-day text-slate-400 text-sm"></i>
                            </div>
                            <input type="date" name="TanggalPeminjaman" value="{{ date('Y-m-d') }}" class="w-full pl-11 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-[20px] text-slate-700 font-semibold input-focus transition-all" required>
                        </div>
                    </div>

                    <div class="bg-blue-50 border border-blue-100 rounded-2xl p-5 flex gap-4">
                        <div class="w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center text-blue-600 shrink-0">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <div>
                            <span class="block text-blue-700 font-extrabold text-sm uppercase tracking-wider mb-0.5">Aturan Peminjaman</span>
                            <p class="text-blue-600/80 text-[13px] font-medium leading-relaxed">Sistem secara otomatis menetapkan batas waktu pengembalian <strong>3 hari</strong> dari sekarang. Keterlambatan akan dikenakan denda sesuai ketentuan.</p>
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 pt-4">
                        <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-extrabold py-5 rounded-[20px] shadow-xl shadow-slate-200 transition-all flex items-center justify-center gap-3">
                            <i class="fas fa-check-circle"></i> Konfirmasi Pinjaman
                        </button>
                        <a href="{{ route('peminjaman.index') }}" class="w-full bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold py-5 rounded-[20px] transition-all text-center">
                            Batalkan
                        </a>
                    </div>
                </form>
            </div>
        </div>
        
        <p class="text-center text-slate-400 text-[12px] mt-8 font-medium">
            <i class="fas fa-shield-alt mr-1 text-blue-400/50"></i> Data transaksi ini dilindungi dan tercatat atas nama {{ Auth::user()->NamaLengkap }}
        </p>
    </div>

</body>
</html>