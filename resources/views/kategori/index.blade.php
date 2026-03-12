<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Buku - Perpus Kita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F8FAFC; }
        .glass-card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); border: 1px solid rgba(226, 232, 240, 0.8); }
        .input-focus:focus { border-color: #0f172a; box-shadow: 0 0 0 4px rgba(15, 23, 42, 0.05); outline: none; }
        .modal-backdrop { background-color: rgba(15, 23, 42, 0.5); backdrop-filter: blur(4px); }
    </style>
</head>
<body class="min-h-screen py-12 px-4">

    <div class="max-w-4xl mx-auto">
        <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Klasifikasi Kategori</h1>
                <p class="text-slate-500 mt-1 font-medium italic">Strukturkan koleksi buku berdasarkan genre dan topik.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-5 py-3 bg-white border border-slate-200 rounded-2xl text-slate-600 font-bold text-sm hover:text-slate-900 hover:shadow-md transition-all">
                <i class="fas fa-th-large text-xs"></i>
                Panel Dashboard
            </a>
        </div>

        @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-100 rounded-2xl flex items-center gap-3 text-emerald-700">
            <div class="w-8 h-8 bg-emerald-500 text-white rounded-lg flex items-center justify-center text-xs shadow-lg shadow-emerald-100">
                <i class="fas fa-check"></i>
            </div>
            <span class="text-sm font-bold">{{ session('success') }}</span>
        </div>
        @endif

        <div class="bg-white rounded-[32px] p-2 shadow-sm border border-slate-100 mb-8">
            <form action="{{ route('kategori.store') }}" method="POST" class="flex flex-col md:flex-row gap-2">
                @csrf
                <div class="flex-grow relative">
                    <div class="absolute left-6 top-1/2 -translate-y-1/2 text-slate-400">
                        <i class="fas fa-tag"></i>
                    </div>
                    <input type="text" name="NamaKategori" placeholder="Input nama kategori baru (contoh: Literasi Digital)" 
                           class="w-full pl-14 pr-6 py-5 bg-slate-50/50 border-none rounded-[26px] font-semibold text-slate-700 input-focus transition-all" required>
                </div>
                <button type="submit" class="md:w-48 bg-slate-900 hover:bg-blue-600 text-white font-extrabold rounded-[26px] py-5 px-8 transition-all flex items-center justify-center gap-3 shadow-lg shadow-slate-200">
                    <i class="fas fa-plus"></i> Tambahkan
                </button>
            </form>
        </div>

        <div class="bg-white border border-slate-100 rounded-[32px] overflow-hidden shadow-sm">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="px-8 py-5 text-[11px] font-extrabold text-slate-400 uppercase tracking-widest">Urutan</th>
                        <th class="px-8 py-5 text-[11px] font-extrabold text-slate-400 uppercase tracking-widest">Identitas Kategori</th>
                        <th class="px-8 py-5 text-[11px] font-extrabold text-slate-400 uppercase tracking-widest text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($kategori as $k)
                    <tr class="group hover:bg-slate-50/50 transition-all">
                        <td class="px-8 py-6">
                            <span class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-500 font-black text-xs group-hover:bg-white transition-all">
                                {{ $loop->iteration }}
                            </span>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-3">
                                <div class="w-2 h-2 rounded-full bg-blue-500"></div>
                                <span class="font-bold text-slate-700 tracking-tight">{{ $k->NamaKategori }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex justify-center gap-3">
                                <button onclick="openModal('editKategori{{ $k->KategoriID }}')" class="w-10 h-10 flex items-center justify-center rounded-xl border border-amber-100 bg-amber-50 text-amber-600 hover:bg-amber-500 hover:text-white transition-all shadow-sm">
                                    <i class="fas fa-edit text-xs"></i>
                                </button>
                                <form action="{{ route('kategori.destroy', $k->KategoriID) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button onclick="return confirm('Hapus kategori ini?')" class="w-10 h-10 flex items-center justify-center rounded-xl border border-red-100 bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-all shadow-sm">
                                        <i class="fas fa-trash-alt text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <div id="editKategori{{ $k->KategoriID }}" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 modal-backdrop">
                        <div class="bg-white rounded-[32px] w-full max-w-md overflow-hidden shadow-2xl">
                            <div class="p-8">
                                <div class="flex justify-between items-center mb-6">
                                    <h3 class="text-xl font-extrabold text-slate-900">Ubah Kategori</h3>
                                    <button onclick="closeModal('editKategori{{ $k->KategoriID }}')" class="text-slate-400 hover:text-slate-600">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <form action="{{ route('kategori.update', $k->KategoriID) }}" method="POST">
                                    @csrf @method('PUT')
                                    <div class="space-y-4">
                                        <label class="text-[11px] font-extrabold text-slate-400 uppercase tracking-widest ml-1">Nama Kategori</label>
                                        <input type="text" name="NamaKategori" value="{{ $k->NamaKategori }}" 
                                               class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl font-bold text-slate-700 input-focus" required>
                                    </div>
                                    <div class="mt-8 flex gap-3">
                                        <button type="submit" class="flex-1 bg-slate-900 text-white font-extrabold py-4 rounded-2xl hover:bg-slate-800 transition-all">
                                            Update Data
                                        </button>
                                        <button type="button" onclick="closeModal('editKategori{{ $k->KategoriID }}')" class="px-6 py-4 bg-slate-100 text-slate-500 font-bold rounded-2xl hover:bg-slate-200 transition-all">
                                            Batal
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-10 text-center">
            <span class="inline-flex items-center gap-2 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">
                <i class="fas fa-info-circle text-blue-500"></i>
                Total {{ count($kategori) }} Kategori Terdaftar
            </span>
        </div>
    </div>

    <script>
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
    </script>
</body>
</html>