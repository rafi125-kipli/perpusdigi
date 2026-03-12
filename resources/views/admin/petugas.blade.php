<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Petugas - Perpustakaan Digital</title>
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
    </style>
</head>
<body class="bg-[#F8FAFC] min-h-screen p-6 md:p-10">

    <div class="max-w-7xl mx-auto">
        <header class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
            <div>
                <nav class="flex items-center gap-2 text-sm font-semibold text-blue-600 mb-2">
                    <a href="{{ route('dashboard') }}" class="hover:underline">Dashboard</a>
                    <i class="fas fa-chevron-right text-[10px] text-slate-400"></i>
                    <span class="text-slate-500">Kelola Petugas</span>
                </nav>
                <h2 class="text-3xl font-extrabold text-slate-800 tracking-tight">Kelola Petugas</h2>
                <p class="text-slate-500 font-medium">Manajemen hak akses dan akun staf perpustakaan.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="bg-white text-slate-700 px-6 py-3 rounded-2xl font-bold shadow-sm border border-slate-100 hover:bg-slate-50 transition-all flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </header>

        @if(session('success'))
        <div class="mb-8 bg-emerald-50 border border-emerald-100 text-emerald-700 px-6 py-4 rounded-[20px] flex items-center gap-3 shadow-sm animate-bounce">
            <i class="fas fa-check-circle text-xl"></i>
            <span class="font-bold text-sm">{{ session('success') }}</span>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-4">
                <div class="bg-white p-8 rounded-[32px] shadow-sm border border-slate-50 sticky top-10">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-100">
                            <i class="fas fa-user-plus text-white"></i>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800">Tambah Petugas</h3>
                    </div>

                    <form action="{{ route('petugas.store') }}" method="POST" class="space-y-5">
                        @csrf
                        <div>
                            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Username</label>
                            <input type="text" name="Username" placeholder="petugas_baru" required
                                class="w-full px-5 py-3.5 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none font-medium text-slate-700">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Email</label>
                            <input type="email" name="Email" placeholder="email@perpus.com" required
                                class="w-full px-5 py-3.5 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none font-medium text-slate-700">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Password</label>
                            <input type="password" name="Password" placeholder="••••••••" required
                                class="w-full px-5 py-3.5 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none font-medium text-slate-700">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Nama Lengkap</label>
                            <input type="text" name="NamaLengkap" placeholder="Nama Lengkap" required
                                class="w-full px-5 py-3.5 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none font-medium text-slate-700">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Alamat Domisili</label>
                            <textarea name="Alamat" rows="3" placeholder="Jl. Contoh No. 123..." required
                                class="w-full px-5 py-3.5 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none font-medium text-slate-700 resize-none"></textarea>
                        </div>
                        
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-2xl shadow-lg shadow-blue-100 transition-all flex items-center justify-center gap-2 mt-4">
                            <i class="fas fa-save"></i> Daftarkan Petugas
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-8">
                <div class="bg-white rounded-[32px] shadow-sm border border-slate-50 overflow-hidden">
                    <div class="p-8 border-b border-slate-50">
                        <h3 class="text-xl font-bold text-slate-800">Petugas Aktif</h3>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-slate-50/50">
                                <tr>
                                    <th class="px-8 py-5 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Informasi Petugas</th>
                                    <th class="px-8 py-5 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Kontak</th>
                                    <th class="px-8 py-5 text-[11px] font-bold text-slate-400 uppercase tracking-widest text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($petugas as $p)
                                <tr class="hover:bg-slate-50/50 transition-colors group">
                                    <td class="px-8 py-6">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-lg group-hover:bg-blue-600 group-hover:text-white transition-all">
                                                {{ substr($p->NamaLengkap, 0, 1) }}
                                            </div>
                                            <div>
                                                <div class="font-extrabold text-slate-800">{{ $p->NamaLengkap }}</div>
                                                <div class="text-xs font-bold text-blue-500">@ {{ $p->Username }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-8 py-6">
                                        <div class="flex flex-col">
                                            <span class="text-sm font-semibold text-slate-600">{{ $p->Email }}</span>
                                            <span class="text-[10px] font-medium text-slate-400"><i class="fas fa-map-marker-alt mr-1"></i> {{ Str::limit($p->Alamat, 30) }}</span>
                                        </div>
                                    </td>
                                    <td class="px-8 py-6 text-center">
                                        <form action="{{ route('petugas.destroy', $p->UserID) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" onclick="return confirm('Hapus akun petugas ini?')" 
                                                class="w-10 h-10 rounded-xl border border-red-100 text-red-500 hover:bg-red-500 hover:text-white transition-all">
                                                <i class="fas fa-trash-alt text-sm"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach

                                @if($petugas->isEmpty())
                                <tr>
                                    <td colspan="3" class="px-8 py-20 text-center">
                                        <img src="https://illustrations.popsy.co/amber/no-messages-for-now.svg" class="w-32 mx-auto mb-4 opacity-50">
                                        <p class="text-slate-400 font-bold tracking-tight">Belum ada petugas yang terdaftar.</p>
                                    </td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html> 