<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Buku - Perpus Kita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F8FAFC; }
        .table-container { background: #ffffff; border-radius: 24px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05); }
    </style>
</head>
<body class="p-4 md:p-8">

    <div class="max-w-6xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Manajemen Koleksi Buku</h1>
                <p class="text-slate-500 text-sm font-medium mt-1">Total koleksi yang tersedia dalam sistem sirkulasi digital.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}" class="px-5 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl font-bold text-sm hover:bg-slate-50 transition-all flex items-center gap-2">
                    <i class="fas fa-home text-[12px]"></i> Dashboard
                </a>
                <a href="{{ route('buku.create') }}" class="px-5 py-2.5 bg-slate-900 text-white rounded-xl font-bold text-sm hover:bg-slate-800 transition-all shadow-lg shadow-slate-200 flex items-center gap-2">
                    <i class="fas fa-plus text-[12px]"></i> Tambah Koleksi
                </a>
            </div>
        </div>

        @if(session('success'))
        <div class="mb-6 bg-emerald-50 border border-emerald-100 text-emerald-700 px-6 py-4 rounded-2xl flex items-center gap-3 animate-fade-in-down">
            <div class="w-8 h-8 bg-emerald-500 text-white rounded-lg flex items-center justify-center text-xs shadow-sm shadow-emerald-200">
                <i class="fas fa-check"></i>
            </div>
            <span class="font-bold text-sm">{{ session('success') }}</span>
        </div>
        @endif

        <div class="table-container border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50 border-bottom border-slate-100">
                            <th class="px-6 py-5 text-[11px] font-extrabold text-slate-400 uppercase tracking-widest">Informasi Utama</th>
                            <th class="px-6 py-5 text-[11px] font-extrabold text-slate-400 uppercase tracking-widest">Kategori</th>
                            <th class="px-6 py-5 text-[11px] font-extrabold text-slate-400 uppercase tracking-widest">Detail Terbit</th>
                            <th class="px-6 py-5 text-[11px] font-extrabold text-slate-400 uppercase tracking-widest text-center">Stok</th>
                            <th class="px-6 py-5 text-[11px] font-extrabold text-slate-400 uppercase tracking-widest text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($buku as $b)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center text-slate-400 group-hover:bg-blue-100 group-hover:text-blue-600 transition-colors">
                                        <i class="fas fa-book"></i>
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-900 leading-tight">{{ $b->Judul }}</div>
                                        <div class="text-[12px] text-slate-500 font-medium mt-0.5">{{ $b->Penulis }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex flex-wrap gap-1.5">
                                    @forelse($b->kategori as $k)
                                        <span class="px-2.5 py-1 bg-slate-100 text-slate-600 rounded-lg text-[10px] font-extrabold uppercase tracking-wider">
                                            {{ $k->NamaKategori }}
                                        </span>
                                    @empty
                                        <span class="text-[11px] text-slate-400 italic">Uncategorized</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="text-sm font-semibold text-slate-700">{{ $b->Penerbit }}</div>
                                <div class="text-[11px] text-slate-400 font-bold mt-0.5">{{ $b->TahunTerbit }}</div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex flex-col items-center">
                                    <span class="px-3 py-1 rounded-full text-[11px] font-extrabold {{ $b->Stok > 5 ? 'bg-blue-50 text-blue-600' : 'bg-rose-50 text-rose-600' }}">
                                        {{ $b->Stok }} Buku
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-5 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('buku.edit', $b->BukuID) }}" class="w-9 h-9 flex items-center justify-center rounded-xl border border-slate-200 text-slate-400 hover:border-blue-200 hover:bg-blue-50 hover:text-blue-600 transition-all" title="Edit Data">
                                        <i class="fas fa-edit text-sm"></i>
                                    </a>
                                    <form action="{{ route('buku.destroy', $b->BukuID) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" onclick="return confirm('Hapus buku ini?')" class="w-9 h-9 flex items-center justify-center rounded-xl border border-slate-200 text-slate-400 hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600 transition-all" title="Hapus Koleksi">
                                            <i class="fas fa-trash-alt text-sm"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            @if($buku->isEmpty())
            <div class="py-20 text-center">
                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-folder-open text-slate-300 text-2xl"></i>
                </div>
                <h3 class="text-slate-900 font-bold">Belum Ada Koleksi</h3>
                <p class="text-slate-500 text-sm mt-1">Mulai tambahkan buku baru ke perpustakaan Anda.</p>
            </div>
            @endif
        </div>
        
        <div class="mt-6 flex justify-between items-center px-2">
            <p class="text-[11px] text-slate-400 font-bold uppercase tracking-widest italic">
                Sistem Manajemen Buku v2.0
            </p>
        </div>
    </div>

</body>
</html>