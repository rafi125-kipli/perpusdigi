<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Perpus Kita Profesional</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F8FAFC; }
        .sidebar-link.active { background: #1e293b; color: white; border-right: 4px solid #3b82f6; }
        @media print {
            .no-print { display: none !important; }
            body { background: white; padding: 0; }
        }
    </style>
</head>
<body class="flex min-h-screen">

    <aside class="no-print w-72 bg-[#0a192f] text-slate-300 flex flex-col sticky top-0 h-screen shadow-2xl z-50">
        <div class="p-8 border-b border-slate-800">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-blue-900/20">
                    <i class="fas fa-book-reader"></i>
                </div>
                <h1 class="text-xl font-black text-white tracking-tight">Perpus Kita</h1>
            </div>
            <span class="text-[10px] font-bold bg-slate-800 px-3 py-1 rounded-full uppercase tracking-[0.2em] text-blue-400">
                {{ Auth::user()->role }} Account
            </span>
        </div>

        <nav class="flex-grow p-4 space-y-2 mt-4">
            <a href="{{ route('dashboard') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl hover:bg-slate-800 transition-all font-semibold text-sm">
                <i class="fas fa-chart-pie w-5"></i> Dashboard
            </a>
            
            @if(Auth::user()->role == 'admin')
            <a href="{{ route('petugas.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl hover:bg-slate-800 transition-all font-semibold text-sm">
                <i class="fas fa-user-shield w-5"></i> Kelola Petugas
            </a>
            @endif

            <a href="{{ route('peminjaman.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl hover:bg-slate-800 transition-all font-semibold text-sm">
                <i class="fas fa-exchange-alt w-5"></i> Sirkulasi Aktif
            </a>

            <a href="{{ route('buku.index') }}" class="sidebar-link flex items-center gap-4 px-4 py-3.5 rounded-xl hover:bg-slate-800 transition-all font-semibold text-sm">
                <i class="fas fa-swatchbook w-5"></i> Katalog Buku
            </a>

            <a href="{{ route('laporan.index') }}" class="sidebar-link active flex items-center gap-4 px-4 py-3.5 rounded-xl transition-all font-semibold text-sm">
                <i class="fas fa-file-invoice w-5"></i> Laporan Rekap
            </a>
        </nav>

        <div class="p-6 border-t border-slate-800">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="w-full flex items-center gap-4 px-4 py-3 text-slate-500 hover:text-red-400 transition-colors font-bold text-sm">
                    <i class="fas fa-sign-out-alt w-5"></i> Keluar Sistem
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-grow p-8 md:p-12">
        <header class="no-print mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Laporan Peminjaman</h2>
                <p class="text-slate-500 font-medium mt-1 italic">Arsip riwayat sirkulasi buku perpustakaan.</p>
            </div>
            <div class="flex items-center gap-4 bg-white p-2 rounded-2xl shadow-sm border border-slate-100 px-6 py-3">
                <i class="far fa-calendar-alt text-blue-500"></i>
                <span class="text-sm font-bold text-slate-700">{{ date('d F Y') }}</span>
            </div>
        </header>

        <section class="no-print bg-white rounded-[32px] p-8 shadow-sm border border-slate-100 mb-8">
            <form action="{{ route('laporan.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end">
                <div>
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1 mb-2 block">Periode Mulai</label>
                    <input type="date" name="tgl_mulai" value="{{ request('tgl_mulai') }}" 
                           class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-3.5 font-bold text-slate-700 focus:ring-4 focus:ring-blue-500/5 transition-all outline-none">
                </div>
                <div>
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1 mb-2 block">Periode Selesai</label>
                    <input type="date" name="tgl_selesai" value="{{ request('tgl_selesai') }}" 
                           class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-3.5 font-bold text-slate-700 focus:ring-4 focus:ring-blue-500/5 transition-all outline-none">
                </div>
                <div class="flex gap-3">
                    <button type="submit" class="flex-grow bg-slate-900 text-white font-extrabold py-3.5 rounded-2xl hover:bg-blue-600 transition-all shadow-lg shadow-slate-200 flex items-center justify-center gap-2">
                        <i class="fas fa-filter text-xs"></i> Filter
                    </button>
                    <button type="button" onclick="window.print()" class="px-6 py-3.5 bg-white border border-slate-200 text-slate-600 rounded-2xl hover:bg-slate-50 transition-all shadow-sm">
                        <i class="fas fa-print"></i>
                    </button>
                </div>
            </form>
        </section>

        <div class="print-container bg-white rounded-[40px] border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50">
                            <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Ref</th>
                            <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Data Peminjam</th>
                            <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Koleksi Buku</th>
                            <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-center">Tgl Pinjam</th>
                            <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-center">Tgl Kembali</th>
                            <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($laporan as $index => $item)
                        <tr class="group hover:bg-slate-50/30 transition-all">
                            <td class="px-8 py-6">
                                <span class="text-xs font-black text-slate-300">#{{ $index + 1 }}</span>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex flex-col">
                                    <span class="font-extrabold text-slate-800 leading-tight">{{ $item->user->NamaLengkap ?? 'N/A' }}</span>
                                    <span class="text-[11px] font-medium text-slate-400 mt-0.5">{{ $item->user->Email ?? '-' }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex flex-col">
                                    <span class="font-bold text-slate-700 leading-tight">{{ $item->buku->Judul ?? 'Data Terhapus' }}</span>
                                    <span class="text-[10px] font-black text-blue-500 uppercase mt-1 tracking-wider italic">ID: {{ $item->BukuID }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-6 text-center text-sm font-bold text-slate-500">
                                {{ date('d/m/y', strtotime($item->TanggalPeminjaman)) }}
                            </td>
                            <td class="px-8 py-6 text-center text-sm font-bold text-slate-500">
                                {!! $item->TanggalPengembalian ? date('d/m/y', strtotime($item->TanggalPengembalian)) : '<span class="text-slate-200 italic font-medium">--/--/--</span>' !!}
                            </td>
                            <td class="px-8 py-6 text-center">
                                @if($item->StatusPeminjaman == 'Dipinjam')
                                <span class="inline-flex px-3 py-1 rounded-lg bg-amber-50 text-amber-600 text-[10px] font-black uppercase tracking-widest border border-amber-100">
                                    Dipinjam
                                </span>
                                @else
                                <span class="inline-flex px-3 py-1 rounded-lg bg-emerald-50 text-emerald-600 text-[10px] font-black uppercase tracking-widest border border-emerald-100">
                                    Selesai
                                </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-8 py-24 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center text-slate-200 mb-4">
                                        <i class="fas fa-folder-open text-2xl"></i>
                                    </div>
                                    <h4 class="text-slate-900 font-extrabold">Data Kosong</h4>
                                    <p class="text-slate-400 text-sm mt-1 max-w-xs mx-auto">Tidak ada riwayat peminjaman yang ditemukan pada periode tanggal ini.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="hidden print:block mt-12 border-t pt-8">
            <div class="flex justify-between items-end text-sm">
                <div>
                    <p class="font-bold">Dicetak Oleh:</p>
                    <p class="mt-8 font-black uppercase">{{ Auth::user()->NamaLengkap }}</p>
                    <p class="text-slate-400 text-xs">Petugas Administrasi</p>
                </div>
                <div class="text-right">
                    <p class="text-slate-400 text-xs italic">Dokumen ini dihasilkan secara otomatis oleh sistem Perpus Kita Profesional.</p>
                </div>
            </div>
        </div>
    </main>

</body>
</html>