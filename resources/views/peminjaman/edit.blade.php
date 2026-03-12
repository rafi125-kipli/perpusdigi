<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koreksi Transaksi - Perpus Kita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F8FAFC; }
        .form-card { background: #ffffff; border-radius: 32px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05); }
        .input-focus:focus { border-color: #f59e0b; box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1); outline: none; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-2xl">
        <div class="mb-8 flex justify-between items-center">
            <a href="{{ route('peminjaman.index') }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-amber-600 transition-colors font-bold text-sm group">
                <i class="fas fa-arrow-left transition-transform group-hover:-translate-x-1"></i> Kembali
            </a>
            <span class="px-4 py-1.5 bg-amber-100 text-amber-700 rounded-full text-[11px] font-extrabold uppercase tracking-widest">
                Mode Koreksi
            </span>
        </div>

        <div class="form-card overflow-hidden border border-slate-100">
            <div class="bg-slate-900 p-10 text-center relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-amber-500/10 rounded-full -mr-16 -mt-16 blur-2xl"></div>
                <div class="absolute bottom-0 left-0 w-24 h-24 bg-amber-500/10 rounded-full -ml-12 -mb-12 blur-2xl"></div>

                <div class="relative z-10">
                    <div class="w-16 h-16 bg-amber-500 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-xl shadow-amber-900/40">
                        <i class="fas fa-edit text-white text-2xl"></i>
                    </div>
                    <h2 class="text-2xl font-extrabold text-white tracking-tight">Koreksi Transaksi</h2>
                    <p class="text-slate-400 text-sm mt-1 font-medium tracking-wide">ID Peminjaman: <span class="text-amber-400">#{{ $peminjaman->PeminjamanID }}</span></p>
                </div>
            </div>

            <div class="p-10">
                <form action="{{ route('peminjaman.update', $peminjaman->PeminjamanID) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <div class="space-y-2">
                        <label class="text-[11px] font-extrabold text-slate-400 uppercase tracking-widest ml-1">Nama Peminjam (Siswa)</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-user text-slate-400 text-sm"></i>
                            </div>
                            <select name="UserID" class="w-full pl-11 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-[20px] text-slate-700 font-semibold appearance-none input-focus transition-all" required>
                                @foreach($user as $u)
                                    <option value="{{ $u->UserID }}" {{ $peminjaman->UserID == $u->UserID ? 'selected' : '' }}>
                                        {{ $u->NamaLengkap }} ({{ $u->Username }})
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
                                <i class="fas fa-book text-slate-400 text-sm"></i>
                            </div>
                            <select name="BukuID" class="w-full pl-11 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-[20px] text-slate-700 font-semibold appearance-none input-focus transition-all" required>
                                @foreach($buku as $b)
                                    <option value="{{ $b->BukuID }}" {{ $peminjaman->BukuID == $b->BukuID ? 'selected' : '' }}>
                                        {{ $b->Judul }}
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
                                <i class="fas fa-calendar-alt text-slate-400 text-sm"></i>
                            </div>
                            <input type="date" name="TanggalPeminjaman" value="{{ $peminjaman->TanggalPeminjaman }}" class="w-full pl-11 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-[20px] text-slate-700 font-semibold input-focus transition-all" required>
                        </div>
                    </div>

                    <div class="bg-amber-50 border border-amber-100 rounded-2xl p-5 flex gap-4">
                        <div class="w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center text-amber-600 shrink-0">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div>
                            <span class="block text-amber-700 font-extrabold text-sm uppercase tracking-wider mb-0.5">Peringatan Koreksi</span>
                            <p class="text-amber-600/80 text-[13px] font-medium leading-relaxed">Pastikan perubahan data sesuai dengan dokumen fisik. Perubahan tanggal dapat mempengaruhi perhitungan denda pengembalian.</p>
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 pt-4">
                        <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-white font-extrabold py-5 rounded-[20px] shadow-xl shadow-amber-200 transition-all flex items-center justify-center gap-3">
                            <i class="fas fa-save"></i> Perbarui Transaksi
                        </button>
                        <a href="{{ route('peminjaman.index') }}" class="w-full bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold py-5 rounded-[20px] transition-all text-center">
                            Batalkan Perubahan
                        </a>
                    </div>
                </form>
            </div>
        </div>
        
        <p class="text-center text-slate-400 text-[12px] mt-8 font-medium">
            <i class="fas fa-history mr-1"></i> Perubahan terakhir akan dicatat dalam log sistem sirkulasi.
        </p>
    </div>

</body>
</html>