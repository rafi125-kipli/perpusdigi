<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Pribadi - Perpus Kita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F8FAFC; }
        .book-card:hover .book-overlay { opacity: 1; transform: translateY(0); }
        .glass-effect { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(8px); }
    </style>
</head>
<body class="text-slate-900">

    <nav class="bg-white/80 backdrop-blur-md border-b border-slate-100 p-5 sticky top-0 z-50">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="bg-blue-600 w-10 h-10 rounded-xl flex items-center justify-center text-white shadow-lg shadow-blue-200">
                    <i class="fas fa-bookmark text-lg"></i>
                </div>
                <h1 class="text-xl font-extrabold tracking-tight italic">Perpus Kita</h1>
            </div>
            <a href="{{ route('home') }}" class="group flex items-center gap-2 text-slate-500 hover:text-blue-600 font-bold text-sm transition-all">
                <i class="fas fa-arrow-left transition-transform group-hover:-translate-x-1"></i> 
                <span>Kembali Jelajahi</span>
            </a>
        </div>
    </nav>

    <div class="container mx-auto mt-12 px-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-12 gap-6">
            <div class="max-w-2xl">
                <h2 class="text-4xl font-black text-slate-900 tracking-tighter">Koleksi Pribadi</h2>
                <p class="text-slate-500 mt-2 font-medium">Kurasikan bacaan favorit Anda dan kelola daftar pinjaman masa depan Anda di sini.</p>
            </div>
            <div class="flex items-center gap-3 bg-white px-6 py-3 rounded-[2rem] border border-slate-100 shadow-sm">
                <span class="relative flex h-3 w-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-blue-500"></span>
                </span>
                <span class="text-slate-700 text-sm font-black uppercase tracking-widest">{{ $koleksi->count() }} Judul Tersimpan</span>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 px-6 py-4 rounded-2xl mb-10 flex items-center animate-fade-in shadow-sm">
                <div class="bg-emerald-500 text-white w-8 h-8 rounded-lg flex items-center justify-center mr-4 shadow-lg shadow-emerald-200">
                    <i class="fas fa-check text-xs"></i>
                </div>
                <span class="text-sm font-bold tracking-tight">{{ session('success') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
            @forelse($koleksi as $item)
                <div class="group bg-white rounded-[2.5rem] shadow-sm hover:shadow-2xl hover:shadow-blue-500/10 transition-all duration-500 border border-slate-100 overflow-hidden flex flex-col h-full relative">
                    
                    <div class="relative aspect-[3/4] bg-slate-50 flex items-center justify-center overflow-hidden">
                        <div class="absolute inset-0 opacity-[0.03]" style="background-image: radial-gradient(#2563eb 2px, transparent 2px); background-size: 20px 20px;"></div>
                        
                        <i class="fas fa-book-open fa-5x text-slate-200 group-hover:scale-110 group-hover:text-blue-100 transition-all duration-700"></i>
                        
                        <div class="absolute top-5 left-5">
                            <span class="glass-effect text-slate-700 text-[9px] font-black uppercase tracking-[0.15em] px-4 py-2 rounded-full border border-white/50 shadow-sm">
                                {{ $item->buku->kategori->first()->NamaKategori ?? 'Literasi' }}
                            </span>
                        </div>

                        <form action="{{ route('koleksi.destroy', $item->KoleksiID) }}" method="POST" class="absolute top-5 right-5 translate-x-4 opacity-0 group-hover:translate-x-0 group-hover:opacity-100 transition-all duration-300">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                class="bg-white text-rose-500 w-10 h-10 rounded-2xl hover:bg-rose-500 hover:text-white shadow-xl flex items-center justify-center transition-all border border-slate-50" 
                                onclick="return confirm('Hapus dari koleksi?')">
                                <i class="fas fa-trash-alt text-sm"></i>
                            </button>
                        </form>
                    </div>

                    <div class="p-8 flex flex-col flex-grow bg-white">
                        <div class="mb-4">
                            <h3 class="font-extrabold text-slate-900 leading-tight mb-2 group-hover:text-blue-600 transition-colors line-clamp-2 text-lg">
                                {{ $item->buku->Judul }}
                            </h3>
                            <div class="flex items-center gap-2">
                                <div class="w-4 h-px bg-slate-300"></div>
                                <p class="text-slate-400 text-[11px] font-bold uppercase tracking-wider">
                                    {{ $item->buku->Penulis }}
                                </p>
                            </div>
                        </div>
                        
                        <div class="mt-auto">
                            <form action="{{ route('pinjam.buku', $item->BukuID) }}" method="POST">
                                @csrf
                                <button type="submit" 
                                    class="w-full bg-slate-900 text-white py-4 rounded-2xl font-black text-[10px] uppercase tracking-[0.2em] hover:bg-blue-600 hover:shadow-xl hover:shadow-blue-500/30 transition-all flex items-center justify-center gap-3">
                                    <i class="fas fa-external-link-alt text-[9px]"></i>
                                    Pinjam Sekarang
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-32 flex flex-col items-center justify-center bg-white rounded-[3rem] border-2 border-dashed border-slate-100 shadow-inner">
                    <div class="relative mb-8">
                        <div class="bg-blue-50 w-28 h-28 rounded-[2rem] flex items-center justify-center">
                            <i class="fas fa-box-open text-blue-200 text-5xl"></i>
                        </div>
                        <div class="absolute -bottom-2 -right-2 bg-white p-2 rounded-xl shadow-lg border border-slate-50">
                            <i class="fas fa-plus text-blue-500 text-xs"></i>
                        </div>
                    </div>
                    <h3 class="text-2xl font-black text-slate-900">Belum ada koleksi</h3>
                    <p class="text-slate-400 mt-2 font-medium max-w-sm text-center">Simpan buku yang Anda minati di katalog untuk menemukannya kembali dengan mudah di sini.</p>
                    <a href="{{ route('home') }}" class="mt-8 bg-blue-600 text-white px-10 py-4 rounded-2xl font-black uppercase text-[10px] tracking-[0.2em] hover:bg-blue-700 transition-all shadow-xl shadow-blue-500/20">
                        Jelajahi Perpustakaan
                    </a>
                </div>
            @endforelse
        </div>
    </div>

    <footer class="mt-32 py-16 border-t border-slate-100 bg-white">
        <div class="container mx-auto px-4 text-center">
            <p class="text-slate-300 text-[10px] font-black uppercase tracking-[0.3em] mb-4">&copy; {{ date('Y') }} Perpus Kita Digital</p>
            <div class="flex justify-center gap-6 text-slate-300">
                <i class="fab fa-instagram hover:text-blue-500 cursor-pointer transition-colors"></i>
                <i class="fab fa-twitter hover:text-blue-500 cursor-pointer transition-colors"></i>
                <i class="fab fa-facebook hover:text-blue-500 cursor-pointer transition-colors"></i>
            </div>
        </div>
    </footer>

</body>
</html>