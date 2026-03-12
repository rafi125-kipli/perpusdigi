<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Perpustakaan Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }
        .sidebar-item.active {
            background: white;
            color: #2563eb;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>
<body class="bg-[#F8FAFC] min-h-screen flex">

    <aside class="w-72 bg-white border-r border-slate-100 flex flex-col sticky top-0 h-screen">
        <div class="p-8">
            <div class="flex items-center gap-3">
                <div class="bg-blue-600 p-2 rounded-xl shadow-lg shadow-blue-100">
                    <i class="fas fa-book-open text-white text-lg"></i>
                </div>
                <div>
                    <h1 class="text-lg font-extrabold text-slate-800 leading-none">Perpus Kita</h1>
                    <span class="text-[10px] bg-blue-50 text-blue-600 px-2 py-0.5 rounded-full font-bold uppercase tracking-wider mt-1 inline-block">
                        {{ Auth::user()->role }}
                    </span>
                </div>
            </div>
        </div>

        <nav class="flex-1 px-4 space-y-2">
            <a href="{{ route('dashboard') }}" class="sidebar-item {{ request()->is('dashboard') ? 'active' : 'text-slate-500 hover:bg-slate-50' }} flex items-center gap-3 px-4 py-3 rounded-2xl font-semibold transition-all">
                <i class="fas fa-grid-2 text-lg"></i> Dashboard
            </a>
            
            @if(Auth::user()->role == 'admin')
            <a href="{{ route('petugas.index') }}" class="sidebar-item {{ request()->is('petugas*') ? 'active' : 'text-slate-500 hover:bg-slate-50' }} flex items-center gap-3 px-4 py-3 rounded-2xl font-semibold transition-all">
                <i class="fas fa-user-shield text-lg"></i> Kelola Petugas
            </a>
            @endif

            <div class="pt-4 pb-2 px-4 text-[10px] font-bold text-slate-400 uppercase tracking-[2px]">Manajemen</div>

            <a href="{{ route('peminjaman.index') }}" class="sidebar-item {{ request()->is('peminjaman*') ? 'active' : 'text-slate-500 hover:bg-slate-50' }} flex items-center gap-3 px-4 py-3 rounded-2xl font-semibold transition-all">
                <i class="fas fa-exchange-alt text-lg"></i> Peminjaman Aktif
            </a>
            <a href="{{ route('buku.index') }}" class="sidebar-item {{ request()->is('buku*') ? 'active' : 'text-slate-500 hover:bg-slate-50' }} flex items-center gap-3 px-4 py-3 rounded-2xl font-semibold transition-all">
                <i class="fas fa-book text-lg"></i> Pendataan Buku
            </a>
            <a href="{{ route('kategori.index') }}" class="sidebar-item {{ request()->is('kategori*') ? 'active' : 'text-slate-500 hover:bg-slate-50' }} flex items-center gap-3 px-4 py-3 rounded-2xl font-semibold transition-all">
                <i class="fas fa-tags text-lg"></i> Kategori Buku
            </a>
            <a href="{{ route('buku.ulasan') }}" class="sidebar-item {{ request()->is('ulasan*') ? 'active' : 'text-slate-500 hover:bg-slate-50' }} flex items-center gap-3 px-4 py-3 rounded-2xl font-semibold transition-all">
                <i class="fas fa-comment-dots text-lg"></i> Ulasan Buku
            </a>
            <a href="{{ route('laporan.index') }}" class="sidebar-item {{ request()->is('laporan*') ? 'active' : 'text-slate-500 hover:bg-slate-50' }} flex items-center gap-3 px-4 py-3 rounded-2xl font-semibold transition-all">
                <i class="fas fa-print text-lg"></i> Laporan
            </a>
        </nav>

        <div class="p-4 border-t border-slate-50">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="w-full flex items-center gap-3 px-4 py-3 text-red-500 hover:bg-red-50 rounded-2xl font-semibold transition-all">
                    <i class="fas fa-sign-out-alt"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 p-8">
        <header class="flex justify-between items-center mb-10">
            <div>
                <h2 class="text-2xl font-extrabold text-slate-800">Halo, {{ Auth::user()->NamaLengkap }} 👋</h2>
                <p class="text-slate-500 text-sm font-medium">Ini ringkasan perpustakaan hari ini.</p>
            </div>
            <div class="flex items-center gap-4 bg-white px-5 py-2.5 rounded-2xl shadow-sm border border-slate-100">
                <i class="far fa-calendar-alt text-blue-600"></i>
                <span class="text-sm font-bold text-slate-700">{{ date('d M Y') }}</span>
            </div>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <div class="bg-white p-6 rounded-[24px] shadow-sm border border-slate-50 group hover:border-blue-200 transition-all">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Total Buku</p>
                        <h3 class="text-3xl font-extrabold text-slate-800">{{ \App\Models\Buku::count() }}</h3>
                    </div>
                    <div class="bg-blue-50 p-3 rounded-xl text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-all">
                        <i class="fas fa-books text-xl"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-[24px] shadow-sm border border-slate-50 group hover:border-orange-200 transition-all">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Dipinjam</p>
                        <h3 class="text-3xl font-extrabold text-slate-800">{{ \App\Models\Peminjaman::where('StatusPeminjaman', 'Dipinjam')->count() }}</h3>
                    </div>
                    <div class="bg-orange-50 p-3 rounded-xl text-orange-600 group-hover:bg-orange-600 group-hover:text-white transition-all">
                        <i class="fas fa-hand-holding-heart text-xl"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-[24px] shadow-sm border border-slate-50 group hover:border-purple-200 transition-all">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Ulasan</p>
                        <h3 class="text-3xl font-extrabold text-slate-800">{{ \App\Models\UlasanBuku::count() }}</h3>
                    </div>
                    <div class="bg-purple-50 p-3 rounded-xl text-purple-600 group-hover:bg-purple-600 group-hover:text-white transition-all">
                        <i class="fas fa-star text-xl"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-[24px] shadow-sm border border-slate-50 group hover:border-emerald-200 transition-all">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Anggota</p>
                        <h3 class="text-3xl font-extrabold text-slate-800">{{ \App\Models\User::where('role', 'peminjam')->count() }}</h3>
                    </div>
                    <div class="bg-emerald-50 p-3 rounded-xl text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-all">
                        <i class="fas fa-user-graduate text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 bg-white p-8 rounded-[32px] shadow-sm border border-slate-50">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-1.5 h-6 bg-blue-600 rounded-full"></div>
                    <h5 class="text-xl font-extrabold text-slate-800">Aksi Cepat Petugas</h5>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <a href="{{ route('peminjaman.create') }}" class="flex items-center gap-4 p-4 rounded-2xl border border-slate-100 hover:border-blue-200 hover:bg-blue-50/50 transition-all group">
                        <div class="bg-slate-100 p-3 rounded-xl group-hover:bg-blue-600 group-hover:text-white transition-all">
                            <i class="fas fa-plus-circle text-lg"></i>
                        </div>
                        <div>
                            <h6 class="font-bold text-slate-800">Tambah Pinjaman</h6>
                            <p class="text-xs text-slate-500 font-medium">Input transaksi buku baru</p>
                        </div>
                    </a>
                    <a href="{{ route('peminjaman.index') }}" class="flex items-center gap-4 p-4 rounded-2xl border border-slate-100 hover:border-orange-200 hover:bg-orange-50/50 transition-all group">
                        <div class="bg-slate-100 p-3 rounded-xl group-hover:bg-orange-600 group-hover:text-white transition-all">
                            <i class="fas fa-check-double text-lg"></i>
                        </div>
                        <div>
                            <h6 class="font-bold text-slate-800">Proses Kembali</h6>
                            <p class="text-xs text-slate-500 font-medium">Update status & stok</p>
                        </div>
                    </a>
                    <a href="{{ route('buku.create') }}" class="flex items-center gap-4 p-4 rounded-2xl border border-slate-100 hover:border-emerald-200 hover:bg-emerald-50/50 transition-all group">
                        <div class="bg-slate-100 p-3 rounded-xl group-hover:bg-emerald-600 group-hover:text-white transition-all">
                            <i class="fas fa-folder-plus text-lg"></i>
                        </div>
                        <div>
                            <h6 class="font-bold text-slate-800">Buku Baru</h6>
                            <p class="text-xs text-slate-500 font-medium">Tambah koleksi pustaka</p>
                        </div>
                    </a>
                    <a href="{{ route('buku.ulasan') }}" class="flex items-center gap-4 p-4 rounded-2xl border border-slate-100 hover:border-purple-200 hover:bg-purple-50/50 transition-all group">
                        <div class="bg-slate-100 p-3 rounded-xl group-hover:bg-purple-600 group-hover:text-white transition-all">
                            <i class="fas fa-star-half-alt text-lg"></i>
                        </div>
                        <div>
                            <h6 class="font-bold text-slate-800">Cek Ulasan</h6>
                            <p class="text-xs text-slate-500 font-medium">Feedback dari pembaca</p>
                        </div>
                    </a>
                </div>
            </div>

            <div class="bg-blue-600 p-8 rounded-[32px] text-white shadow-xl shadow-blue-200 relative overflow-hidden">
                <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-blue-500 rounded-full opacity-50"></div>
                <h5 class="text-xl font-extrabold mb-6 relative z-10">Informasi Sistem</h5>
                <ul class="space-y-4 relative z-10">
                    <li class="flex items-center gap-3 text-sm font-medium opacity-90">
                        <i class="fas fa-clock w-5 text-blue-200"></i> Pinjam Maks 7 Hari
                    </li>
                    <li class="flex items-center gap-3 text-sm font-medium opacity-90">
                        <i class="fas fa-money-bill-wave w-5 text-blue-200"></i> Denda Rp 1.000 / Hari
                    </li>
                    <li class="flex items-center gap-3 text-sm font-medium opacity-90">
                        <i class="fas fa-sync w-5 text-blue-200"></i> Update Stok Real-time
                    </li>
                    <li class="flex items-center gap-3 text-sm font-medium opacity-90">
                        <i class="fas fa-shield-alt w-5 text-blue-200"></i> Keamanan Pro Mode
                    </li>
                </ul>
                <div class="mt-8 pt-6 border-t border-blue-400 relative z-10">
                    <p class="text-[10px] font-bold uppercase tracking-widest text-blue-200">Versi Aplikasi</p>
                    <p class="font-bold">Perpus Kita v2.1 PRO</p>
                </div>
            </div>
        </div>
    </main>

</body>
</html>