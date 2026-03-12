<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku - Perpus Kita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F8FAFC; }
        .form-card { background: #ffffff; border-radius: 32px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05); }
        .input-focus:focus { border-color: #0f172a; box-shadow: 0 0 0 4px rgba(15, 23, 42, 0.05); outline: none; }
        .category-scroll::-webkit-scrollbar { width: 5px; }
        .category-scroll::-webkit-scrollbar-track { background: #f1f5f9; }
        .category-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>
</head>
<body class="min-h-screen py-12 px-4">

    <div class="max-w-3xl mx-auto">
        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <a href="{{ route('buku.index') }}" class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-500 hover:text-slate-900 transition-all shadow-sm">
                    <i class="fas fa-arrow-left text-sm"></i>
                </a>
                <div>
                    <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Koleksi Pustaka Baru</h1>
                    <p class="text-slate-500 text-sm font-medium">Lengkapi metadata buku untuk inventaris.</p>
                </div>
            </div>
            <div class="hidden md:block">
                <span class="px-4 py-2 bg-blue-50 text-blue-700 rounded-xl text-[11px] font-extrabold uppercase tracking-widest border border-blue-100">
                    Sistem Sirkulasi v2.0
                </span>
            </div>
        </div>

        <div class="form-card border border-slate-100 overflow-hidden">
            <form action="{{ route('buku.store') }}" method="POST">
                @csrf
                
                <div class="p-8 md:p-12 space-y-10">
                    
                    <div class="space-y-6">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-8 h-8 bg-slate-900 rounded-lg flex items-center justify-center text-white text-xs">1</div>
                            <h2 class="font-extrabold text-slate-900 tracking-tight">Identitas Utama Buku</h2>
                        </div>
                        
                        <div class="space-y-2">
                            <label class="text-[11px] font-extrabold text-slate-400 uppercase tracking-widest ml-1">Judul Lengkap</label>
                            <input type="text" name="Judul" placeholder="Contoh: Laskar Pelangi" class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-[20px] text-slate-700 font-semibold input-focus transition-all" required>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-[11px] font-extrabold text-slate-400 uppercase tracking-widest ml-1">Penulis / Pengarang</label>
                                <input type="text" name="Penulis" placeholder="Nama pengarang" class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-[20px] text-slate-700 font-semibold input-focus transition-all" required>
                            </div>
                            <div class="space-y-2">
                                <label class="text-[11px] font-extrabold text-slate-400 uppercase tracking-widest ml-1">Penerbit</label>
                                <input type="text" name="Penerbit" placeholder="Nama perusahaan penerbit" class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-[20px] text-slate-700 font-semibold input-focus transition-all" required>
                            </div>
                        </div>
                    </div>

                    <hr class="border-slate-100">

                    <div class="space-y-6">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-8 h-8 bg-slate-900 rounded-lg flex items-center justify-center text-white text-xs">2</div>
                            <h2 class="font-extrabold text-slate-900 tracking-tight">Inventaris & Klasifikasi</h2>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-[11px] font-extrabold text-slate-400 uppercase tracking-widest ml-1">Tahun Terbit</label>
                                <input type="number" name="TahunTerbit" placeholder="YYYY" class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-[20px] text-slate-700 font-semibold input-focus transition-all" required>
                            </div>
                            <div class="space-y-2">
                                <label class="text-[11px] font-extrabold text-slate-400 uppercase tracking-widest ml-1">Ketersediaan Stok</label>
                                <div class="relative">
                                    <input type="number" name="Stok" placeholder="0" min="0" class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-[20px] text-slate-700 font-semibold input-focus transition-all" required>
                                    <span class="absolute right-5 top-1/2 -translate-y-1/2 text-[10px] font-extrabold text-slate-400 uppercase">Eksemplar</span>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <label class="text-[11px] font-extrabold text-slate-400 uppercase tracking-widest ml-1">Pilih Kategori</label>
                            <div class="bg-slate-50 border border-slate-200 rounded-[24px] p-6">
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 max-h-[200px] overflow-y-auto pr-2 category-scroll">
                                    @foreach($kategori as $k)
                                    <label class="group flex items-center gap-3 p-3 bg-white border border-slate-100 rounded-xl cursor-pointer hover:border-blue-200 hover:bg-blue-50 transition-all shadow-sm">
                                        <input type="checkbox" name="KategoriID[]" value="{{ $k->KategoriID }}" class="w-5 h-5 rounded-md border-slate-300 text-slate-900 focus:ring-0 focus:ring-offset-0">
                                        <span class="text-xs font-bold text-slate-600 group-hover:text-blue-700">{{ $k->NamaKategori }}</span>
                                    </label>
                                    @endforeach
                                </div>
                            </div>
                            <p class="text-[11px] text-slate-400 italic flex items-center gap-2 mt-2">
                                <i class="fas fa-question-circle"></i> Kategori tidak ada? Tambahkan di menu Manajemen Kategori.
                            </p>
                        </div>
                    </div>

                    <div class="pt-6">
                        <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-extrabold py-5 rounded-[24px] shadow-xl shadow-slate-200 transition-all flex items-center justify-center gap-3">
                            <i class="fas fa-plus-circle"></i> Daftarkan ke Pustaka
                        </button>
                    </div>
                </div>
            </form>
        </div>
        
        <p class="text-center text-slate-400 text-[11px] mt-8 font-extrabold uppercase tracking-[0.2em]">
            Digital Library Management System
        </p>
    </div>

</body>
</html>