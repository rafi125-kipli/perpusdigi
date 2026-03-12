<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sirkulasi Buku - Perpustakaan Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F8FAFC; }
        .sidebar-gradient { background: linear-gradient(180deg, #0F172A 0%, #1E293B 100%); }
        .status-pulse { animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: .5; } }
    </style>
</head>
<body class="flex min-h-screen">

    <aside class="w-72 sidebar-gradient text-slate-300 hidden lg:flex flex-col sticky top-0 h-screen shadow-2xl">
        <div class="p-8">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-900/20">
                    <i class="fas fa-book-open text-white text-lg"></i>
                </div>
                <h1 class="text-xl font-extrabold text-white tracking-tight">Perpus<span class="text-blue-500">Kita</span></h1>
            </div>
            <div class="inline-block px-3 py-1 rounded-lg bg-slate-800 border border-slate-700 mt-2">
                <span class="text-[10px] font-bold uppercase tracking-[2px] text-blue-400">{{ Auth::user()->role }}</span>
            </div>
        </div>

        <nav class="flex-1 px-4 space-y-1">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl hover:bg-slate-800 transition-all font-semibold group {{ request()->is('dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/40' : '' }}">
                <i class="fas fa-columns w-5 text-center group-hover:scale-110 transition-transform"></i> Dashboard
            </a>
            
            @if(Auth::user()->role == 'admin')
            <a href="{{ route('petugas.index') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl hover:bg-slate-800 transition-all font-semibold group {{ request()->is('petugas*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/40' : '' }}">
                <i class="fas fa-user-shield w-5 text-center group-hover:scale-110 transition-transform"></i> Kelola Petugas
            </a>
            @endif

            <a href="{{ route('peminjaman.index') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all font-semibold group {{ request()->is('peminjaman*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/40' : 'bg-slate-800/40 text-blue-400 border border-blue-500/20' }}">
                <i class="fas fa-exchange-alt w-5 text-center group-hover:scale-110 transition-transform"></i> Sirkulasi Buku
            </a>

            <a href="{{ route('buku.index') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl hover:bg-slate-800 transition-all font-semibold group {{ request()->is('buku*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/40' : '' }}">
                <i class="fas fa-book w-5 text-center group-hover:scale-110 transition-transform"></i> Pendataan Buku
            </a>

            <a href="{{ route('laporan.index') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl hover:bg-slate-800 transition-all font-semibold group {{ request()->is('laporan*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/40' : '' }}">
                <i class="fas fa-file-invoice w-5 text-center group-hover:scale-110 transition-transform"></i> Laporan
            </a>
        </nav>

        <div class="p-6 border-t border-slate-800">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="w-full flex items-center gap-3 px-4 py-3.5 rounded-2xl text-red-400 hover:bg-red-500/10 transition-all font-bold">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 p-6 md:p-10 overflow-y-auto">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
            <div>
                <h2 class="text-3xl font-extrabold text-slate-800 tracking-tight">Sirkulasi Buku</h2>
                <p class="text-slate-500 font-medium">Monitoring peminjaman dan pengembalian secara real-time.</p>
            </div>
            <a href="{{ route('peminjaman.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-[20px] font-bold shadow-xl shadow-blue-200 transition-all flex items-center gap-3">
                <i class="fas fa-plus"></i> Pinjaman Baru
            </a>
        </div>

        @if(session('success'))
        <div class="mb-8 bg-emerald-50 border border-emerald-100 text-emerald-700 px-6 py-4 rounded-2xl flex items-center gap-3 shadow-sm">
            <i class="fas fa-check-circle text-xl"></i>
            <span class="font-bold text-sm">{{ session('success') }}</span>
        </div>
        @endif

        <div class="bg-white rounded-[32px] shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50/50">
                        <tr>
                            <th class="px-8 py-5 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Peminjam & Buku</th>
                            <th class="px-8 py-5 text-[11px] font-bold text-slate-400 uppercase tracking-widest text-center">Tgl Pinjam</th>
                            <th class="px-8 py-5 text-[11px] font-bold text-slate-400 uppercase tracking-widest text-center">Tenggat</th>
                            <th class="px-8 py-5 text-[11px] font-bold text-slate-400 uppercase tracking-widest text-right">Denda</th>
                            <th class="px-8 py-5 text-[11px] font-bold text-slate-400 uppercase tracking-widest text-center">Status</th>
                            <th class="px-8 py-5 text-[11px] font-bold text-slate-400 uppercase tracking-widest text-center">Opsi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($peminjaman as $item)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center font-bold text-slate-600 uppercase">
                                        {{ substr($item->user->NamaLengkap, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="font-extrabold text-slate-800">{{ $item->user->NamaLengkap }}</div>
                                        <div class="text-xs font-bold text-blue-600 flex items-center gap-1">
                                            <i class="fas fa-book text-[10px]"></i> {{ $item->buku->Judul }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6 text-center text-sm font-semibold text-slate-500">
                                {{ date('d M Y', strtotime($item->TanggalPeminjaman)) }}
                            </td>
                            <td class="px-8 py-6 text-center">
                                @php $isLate = $item->StatusPeminjaman == 'Dipinjam' && $item->denda_estimasi > 0; @endphp
                                <div class="flex flex-col items-center">
                                    <span class="text-sm font-bold {{ $isLate ? 'text-red-500' : 'text-slate-700' }}">
                                        {{ date('d M Y', strtotime($item->TanggalPengembalian)) }}
                                    </span>
                                    @if($isLate)
                                    <span class="text-[10px] font-extrabold bg-red-100 text-red-600 px-2 py-0.5 rounded-full mt-1">TELAT</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-8 py-6 text-right">
                                <div class="font-bold {{ $isLate || $item->Denda > 0 ? 'text-red-600' : 'text-slate-400' }}">
                                    Rp{{ number_format($item->StatusPeminjaman == 'Dipinjam' ? $item->denda_estimasi : $item->Denda, 0, ',', '.') }}
                                </div>
                            </td>
                            <td class="px-8 py-6 text-center">
                                @if($item->StatusPeminjaman == 'Pending')
                                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-amber-50 text-amber-600 text-xs font-bold border border-amber-100 status-pulse">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Pending
                                    </span>
                                @elseif($item->StatusPeminjaman == 'Dipinjam')
                                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-blue-50 text-blue-600 text-xs font-bold border border-blue-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-emerald-50 text-emerald-600 text-xs font-bold border border-emerald-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Selesai
                                    </span>
                                @endif
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex justify-center gap-2">
                                    @if($item->StatusPeminjaman == 'Pending')
                                    <form action="{{ route('peminjaman.approve', $item->PeminjamanID) }}" method="POST">
                                        @csrf
                                        <button class="w-9 h-9 rounded-xl bg-blue-600 text-white hover:bg-blue-700 transition-all shadow-lg shadow-blue-100" title="Approve">
                                            <i class="fas fa-check text-xs"></i>
                                        </button>
                                    </form>
                                    @endif

                                    @if($item->StatusPeminjaman == 'Dipinjam')
                                    <form action="{{ route('peminjaman.update', $item->PeminjamanID) }}" method="POST">
                                        @csrf @method('PUT')
                                        <input type="hidden" name="StatusPeminjaman" value="Dikembalikan">
                                        <button class="w-9 h-9 rounded-xl bg-emerald-500 text-white hover:bg-emerald-600 transition-all shadow-lg shadow-emerald-100" title="Kembalikan">
                                            <i class="fas fa-undo-alt text-xs"></i>
                                        </button>
                                    </form>
                                    @endif

                                    <a href="{{ route('peminjaman.edit', $item->PeminjamanID) }}" class="w-9 h-9 rounded-xl bg-slate-100 text-slate-600 hover:bg-slate-200 transition-all flex items-center justify-center">
                                        <i class="fas fa-pen text-xs"></i>
                                    </a>

                                    <form action="{{ route('peminjaman.destroy', $item->PeminjamanID) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button class="w-9 h-9 rounded-xl bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-all flex items-center justify-center">
                                            <i class="fas fa-trash text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-8 py-24 text-center">
                                <div class="bg-slate-50 w-20 h-20 rounded-[24px] flex items-center justify-center mx-auto mb-4 text-slate-300 text-3xl">
                                    <i class="fas fa-box-open"></i>
                                </div>
                                <h4 class="text-slate-800 font-bold italic">Belum ada transaksi.</h4>
                                <p class="text-slate-400 text-sm">Semua sirkulasi buku akan muncul di sini.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>