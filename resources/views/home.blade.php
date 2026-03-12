<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku - Perpus Kita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8FAFC;
        }

        [x-cloak] {
            display: none !important;
        }

        .glass-nav {
            background: rgba(37, 99, 235, 0.95);
            backdrop-filter: blur(10px);
        }

        .card-zoom:hover img {
            transform: scale(1.05);
        }
    </style>
</head>

<body x-data="{ openModal: false, selectedBuku: null, selectedJudul: '' }">

    <nav class="glass-nav text-white shadow-xl sticky top-0 z-50 px-6 py-4">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center border border-white/30">
                    <i class="fas fa-book-open"></i>
                </div>
                <h1 class="text-xl font-extrabold tracking-tight italic">Perpus Kita</h1>
            </div>

            <div class="hidden md:flex items-center gap-6">
                <a href="{{ route('home') }}" class="text-sm font-bold opacity-100 border-b-2 border-white pb-1">Katalog</a>
                <a href="{{ route('peminjaman.user') }}" class="text-sm font-bold opacity-70 hover:opacity-100 transition flex items-center gap-2">
                    Pinjaman Saya
                </a>
                <a href="{{ route('koleksi.index') }}" class="text-sm font-bold opacity-70 hover:opacity-100 transition">Koleksi Saya</a>
            </div>

            <div class="flex items-center gap-4 border-l border-white/20 pl-6">
                <div class="text-right hidden sm:block">
                    <p class="text-[10px] uppercase font-black opacity-60 leading-none">Peminjam</p>
                    <p class="text-sm font-bold">{{ Auth::user()->NamaLengkap }}</p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="bg-red-500/20 hover:bg-red-500 text-white border border-red-500/50 px-4 py-2 rounded-xl text-[10px] font-black uppercase transition-all">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
        </div>
    </nav>

    <div class="container mx-auto mt-10 px-4 pb-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 flex items-center gap-6 relative overflow-hidden group">
                <div class="absolute right-0 top-0 opacity-[0.03] group-hover:scale-110 transition-transform">
                    <i class="fas fa-book-reader text-9xl"></i>
                </div>
                <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-2xl shadow-inner">
                    <i class="fas fa-bookmark"></i>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Pinjaman Aktif</p>
                    <h3 class="text-3xl font-black text-slate-800">{{ $peminjaman->where('StatusPeminjaman', 'Dipinjam')->count() }}</h3>
                </div>
            </div>

            <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 flex items-center gap-6">
                <div class="w-16 h-16 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center text-2xl shadow-inner">
                    <i class="fas fa-history"></i>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Menunggu</p>
                    <h3 class="text-3xl font-black text-slate-800">{{ $peminjaman->where('StatusPeminjaman', 'Pending')->count() }}</h3>
                </div>
            </div>

            <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 flex items-center gap-6">
                <div class="w-16 h-16 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center text-2xl shadow-inner">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Selesai</p>
                    <h3 class="text-3xl font-black text-slate-800">{{ $peminjaman->where('StatusPeminjaman', 'Kembali')->count() }}</h3>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
            <div class="p-8 md:p-10 flex flex-col md:flex-row justify-between items-center gap-6 bg-slate-50/50 border-b border-slate-100">
                <div>
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight">Katalog Buku</h2>
                    <p class="text-slate-500 font-medium text-sm italic">Temukan literatur favorit Anda di sini.</p>
                </div>
                <div class="relative w-full md:w-80 group">
                    <input type="text" placeholder="Cari judul atau penulis..."
                        class="w-full pl-12 pr-4 py-4 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none text-sm font-semibold transition-all shadow-inner bg-white">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-blue-500 transition-colors"></i>
                </div>
            </div>

            <div class="overflow-x-auto px-4 pb-8">
                <table class="w-full text-left border-separate border-spacing-y-4">
                    <thead>
                        <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">
                            <th class="px-6 py-4">Detail Literatur</th>
                            <th class="px-6 py-4 text-center">Stok Fisik</th>
                            <th class="px-6 py-4 text-center">Aksi Cepat</th>
                            <th class="px-6 py-4 text-center">Interaksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($buku as $b)
                        <tr class="bg-white hover:bg-slate-50 transition-all group">
                            <td class="px-6 py-6 border-y border-l border-slate-100 first:rounded-l-2xl">
                                <div class="flex flex-col">
                                    <span class="font-extrabold text-slate-900 leading-tight group-hover:text-blue-600 transition-colors">{{ $b->Judul }}</span>
                                    <span class="text-xs font-bold text-slate-400 mt-1 uppercase tracking-wider">{{ $b->Penulis }}</span>
                                    <div class="mt-3 flex items-center gap-1">
                                        @php $rating = round($b->ulasan->avg('Rating') ?? 0); @endphp
                                        @for($i=1; $i<=5; $i++)
                                            <i class="fas fa-star text-[10px] {{ $i <= $rating ? 'text-amber-400' : 'text-slate-200' }}"></i>
                                            @endfor
                                            <span class="text-[9px] font-black text-slate-400 ml-2 bg-slate-100 px-2 py-0.5 rounded-full">{{ $b->ulasan->count() }} ULASAN</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-6 border-y border-slate-100 text-center">
                                @if($b->Stok > 0)
                                <div class="inline-flex items-center gap-2 bg-emerald-50 text-emerald-600 px-4 py-1.5 rounded-full border border-emerald-100 shadow-sm shadow-emerald-100/50">
                                    <div class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></div>
                                    <span class="text-[10px] font-black uppercase">{{ $b->Stok }} Ready</span>
                                </div>
                                @else
                                <span class="bg-rose-50 text-rose-600 px-4 py-1.5 rounded-full text-[10px] font-black uppercase border border-rose-100">Out of Stock</span>
                                @endif
                            </td>
                            <td class="px-6 py-6 border-y border-slate-100 text-center">
                                @php
                                $userPinjam = $peminjaman->where('BukuID', $b->BukuID)->whereIn('StatusPeminjaman', ['Pending', 'Dipinjam'])->first();
                                @endphp

                                @if($userPinjam)
                                @if($userPinjam->StatusPeminjaman == 'Pending')
                                <span class="inline-flex items-center gap-2 bg-amber-50 text-amber-600 px-5 py-2 rounded-xl text-[10px] font-black uppercase border border-amber-200 italic">
                                    <i class="fas fa-clock"></i> Diproses
                                </span>
                                @else
                                <span class="inline-flex items-center gap-2 bg-blue-50 text-blue-600 px-5 py-2 rounded-xl text-[10px] font-black uppercase border border-blue-200 italic">
                                    <i class="fas fa-book-reader"></i> Dibaca
                                </span>
                                @endif
                                @elseif($b->Stok > 0)
                                <form action="{{ route('pinjam.buku', $b->BukuID) }}" method="POST">
                                    @csrf
                                    <button class="bg-slate-900 text-white px-6 py-2.5 rounded-xl hover:bg-blue-600 shadow-lg shadow-slate-200 transition-all text-[10px] font-black uppercase tracking-tighter">
                                        Pinjam Buku
                                    </button>
                                </form>
                                @else
                                <button disabled class="bg-slate-50 text-slate-300 px-6 py-2.5 rounded-xl text-[10px] font-black uppercase cursor-not-allowed italic border border-slate-100">Locked</button>
                                @endif
                            </td>
                            <td class="px-6 py-6 border-y border-r border-slate-100 first:rounded-r-2xl text-center">
                                <div class="flex justify-center gap-2">
                                    <form action="{{ route('koleksi.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="BukuID" value="{{ $b->BukuID }}">
                                        <button class="w-10 h-10 flex items-center justify-center text-rose-500 hover:bg-rose-50 rounded-xl transition border border-slate-100 shadow-sm" title="Favorit">
                                            <i class="fas fa-heart text-sm"></i>
                                        </button>
                                    </form>
                                    <button @click="openModal = true; selectedBuku = {{ $b->BukuID }}; selectedJudul = '{{ $b->Judul }}'"
                                        class="w-10 h-10 flex items-center justify-center text-amber-500 hover:bg-amber-50 rounded-xl transition border border-slate-100 shadow-sm" title="Beri Review">
                                        <i class="fas fa-comment-dots text-sm"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div x-show="openModal" class="fixed inset-0 z-[60] overflow-y-auto" x-cloak>
        <div class="flex items-center justify-center min-h-screen px-4 py-12">
            <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-md" @click="openModal = false"></div>
            <div class="bg-white rounded-[2.5rem] overflow-hidden shadow-2xl transform transition-all sm:max-w-md sm:w-full p-10 z-[70] border border-slate-100">
                <div class="text-center mb-8">
                    <div class="w-20 h-20 bg-blue-50 text-blue-600 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-inner">
                        <i class="fas fa-pen-fancy text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-black text-slate-900 uppercase tracking-tight">Tulis Ulasan</h3>
                    <p class="text-slate-400 font-bold text-xs mt-1 italic px-4" x-text="selectedJudul"></p>
                </div>

                <form action="{{ route('ulasan.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="BukuID" :value="selectedBuku">

                    <div class="mb-8">
                        <label class="block text-slate-400 text-[9px] font-black uppercase tracking-[0.3em] text-center mb-4 leading-none">Berikan Rating Bintang</label>
                        <div class="flex justify-center gap-3">
                            <template x-for="i in 5">
                                <label :for="'r'+i" class="cursor-pointer group">
                                    <input type="radio" name="Rating" :id="'r'+i" :value="i" class="hidden peer" required>
                                    <i class="fas fa-star text-3xl text-slate-100 peer-checked:text-amber-400 group-hover:text-amber-200 transition-all drop-shadow-sm"></i>
                                </label>
                            </template>
                        </div>
                    </div>

                    <div class="mb-8 group">
                        <textarea name="Ulasan" rows="4"
                            class="w-full p-5 border border-slate-100 rounded-[1.5rem] focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all text-sm font-medium shadow-inner bg-slate-50 placeholder-slate-300"
                            placeholder="Tuliskan pengalaman membaca Anda secara singkat..." required></textarea>
                    </div>

                    <div class="flex gap-4">
                        <button type="button" @click="openModal = false" class="flex-1 px-4 py-4 text-slate-400 hover:text-slate-600 font-black uppercase text-[10px] tracking-widest transition">Batal</button>
                        <button type="submit" class="flex-1 px-6 py-4 bg-blue-600 text-white rounded-2xl font-black uppercase text-[10px] tracking-[0.2em] hover:bg-blue-700 shadow-xl shadow-blue-500/20 transition-all">Submit Ulasan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>

</html>