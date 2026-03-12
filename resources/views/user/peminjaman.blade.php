<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjaman Saya - Perpus Kita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F8FAFC; }
        .status-pill { transition: all 0.3s ease; }
    </style>
</head>
<body class="text-slate-900">

    <nav class="bg-white/80 backdrop-blur-md border-b border-slate-100 p-5 sticky top-0 z-50">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="bg-blue-600 w-10 h-10 rounded-xl flex items-center justify-center text-white shadow-lg shadow-blue-200">
                    <i class="fas fa-history text-lg"></i>
                </div>
                <h1 class="text-xl font-extrabold tracking-tight italic">Perpus Kita</h1>
            </div>
            
            <div class="flex items-center gap-8">
                <div class="hidden md:flex items-center gap-6">
                    <a href="{{ route('home') }}" class="text-sm font-bold text-slate-400 hover:text-blue-600 transition">Katalog</a>
                    <a href="{{ route('peminjaman.user') }}" class="text-sm font-bold text-blue-600 border-b-2 border-blue-600 pb-1">Pinjaman Saya</a>
                </div>

                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-slate-900 hover:bg-red-600 text-white px-5 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mx-auto mt-12 px-4 pb-24">
        <div class="mb-10 text-center md:text-left">
            <h2 class="text-3xl font-black text-slate-900 tracking-tighter">Aktivitas Pinjaman</h2>
            <p class="text-slate-500 font-medium mt-1">Pantau status buku yang sedang Anda baca dan riwayat pengembalian.</p>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-separate border-spacing-0">
                    <thead>
                        <tr class="bg-slate-50/50">
                            <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-100">Informasi Buku</th>
                            <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-100">Waktu Pinjam</th>
                            <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-100">Batas Waktu</th>
                            <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-100 text-center">Status</th>
                            <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-100 text-right">Kewajiban Denda</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($peminjaman as $p)
                        <tr class="group hover:bg-blue-50/30 transition-all duration-300 row-hover">
                            <td class="px-8 py-6">
                                <div class="flex flex-col">
                                    <span class="font-bold text-slate-800 text-base leading-tight group-hover:text-blue-600 transition-colors">
                                        {{ $p->buku->Judul ?? 'Buku Tidak Ditemukan' }}
                                    </span>
                                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mt-1">
                                        {{ $p->buku->Penulis ?? 'Tanpa Penulis' }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-400">
                                        <i class="far fa-calendar-alt text-xs"></i>
                                    </div>
                                    <span class="text-sm font-semibold text-slate-600">{{ $p->TanggalPeminjaman }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg {{ $p->StatusPeminjaman == 'Dipinjam' ? 'bg-amber-50 text-amber-500' : 'bg-slate-100 text-slate-400' }} flex items-center justify-center">
                                        <i class="fas fa-hourglass-end text-xs"></i>
                                    </div>
                                    <span class="text-sm font-bold {{ $p->StatusPeminjaman == 'Dipinjam' ? 'text-amber-600' : 'text-slate-400' }}">
                                        {{ $p->TanggalPengembalian }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-8 py-6 text-center">
                                @if($p->StatusPeminjaman == 'Dipinjam')
                                    <span class="status-pill inline-flex items-center gap-2 bg-blue-50 text-blue-600 px-4 py-2 rounded-xl text-[10px] font-black uppercase border border-blue-100 shadow-sm shadow-blue-100/50">
                                        <span class="w-1.5 h-1.5 bg-blue-500 rounded-full animate-pulse"></span>
                                        Sedang Dipinjam
                                    </span>
                                @elseif($p->StatusPeminjaman == 'Pending')
                                    <span class="status-pill inline-flex items-center gap-2 bg-amber-50 text-amber-600 px-4 py-2 rounded-xl text-[10px] font-black uppercase border border-amber-100">
                                        <i class="fas fa-spinner fa-spin"></i> Memproses
                                    </span>
                                @else
                                    <span class="status-pill inline-flex items-center gap-2 bg-emerald-50 text-emerald-600 px-4 py-2 rounded-xl text-[10px] font-black uppercase border border-emerald-100 opacity-70">
                                        <i class="fas fa-check-double"></i> Selesai
                                    </span>
                                @endif
                            </td>
                            <td class="px-8 py-6 text-right">
                                @php 
                                    $dendaVal = $p->Denda > 0 ? $p->Denda : ($p->denda_estimasi ?? 0);
                                @endphp
                                
                                @if($dendaVal > 0)
                                    <div class="flex flex-col items-end">
                                        <span class="text-rose-600 font-black text-sm">Rp {{ number_format($dendaVal, 0, ',', '.') }}</span>
                                        @if($p->StatusPeminjaman == 'Dipinjam' && $dendaVal > 0)
                                            <span class="text-[9px] font-bold text-rose-400 uppercase tracking-tighter">Terlambat!</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-slate-300 font-bold text-xs uppercase italic tracking-widest">Lunas / Nihil</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-8 py-32 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-20 h-20 bg-slate-50 rounded-3xl flex items-center justify-center mb-6">
                                        <i class="fas fa-folder-open text-slate-200 text-3xl"></i>
                                    </div>
                                    <h4 class="text-xl font-bold text-slate-800">Riwayat Kosong</h4>
                                    <p class="text-slate-400 mt-1 max-w-xs mx-auto font-medium">Anda belum melakukan peminjaman buku apapun sejauh ini.</p>
                                    <a href="{{ route('home') }}" class="mt-8 bg-blue-600 text-white px-8 py-3 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-blue-700 transition-all shadow-xl shadow-blue-100">
                                        Mulai Meminjam
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-8 bg-amber-50 rounded-2xl p-6 border border-amber-100 flex items-start gap-4">
            <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center text-amber-600 shrink-0">
                <i class="fas fa-info-circle"></i>
            </div>
            <div>
                <h5 class="text-sm font-bold text-amber-900 leading-tight">Catatan Penting</h5>
                <p class="text-xs text-amber-700 mt-1 font-medium opacity-80 leading-relaxed">
                    Harap kembalikan buku tepat waktu untuk menghindari denda harian. Jika status buku <b>"Sedang Dipinjam"</b> sudah melewati <b>Batas Waktu</b>, sistem akan menghitung denda secara otomatis.
                </p>
            </div>
        </div>
    </div>

</body>
</html>