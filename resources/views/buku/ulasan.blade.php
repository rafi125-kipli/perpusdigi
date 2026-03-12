<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ulasan Pelanggan - Perpus Kita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F8FAFC; }
        .review-card { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .review-card:hover { transform: translateY(-4px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05); }
        .avatar-gradient { background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); }
    </style>
</head>
<body class="min-h-screen py-12 px-4">

    <div class="max-w-5xl mx-auto">
        <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-amber-50 text-amber-600 rounded-full text-[10px] font-extrabold uppercase tracking-wider border border-amber-100 mb-3">
                    <i class="fas fa-star text-[8px]"></i> Feedback Pembaca
                </div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Ulasan Pelanggan</h1>
                <p class="text-slate-500 mt-1 font-medium">Umpan balik dan apresiasi dari komunitas pembaca.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 px-5 py-3 bg-white border border-slate-200 rounded-2xl text-slate-600 font-bold text-sm hover:bg-slate-50 transition-all shadow-sm">
                <i class="fas fa-house-user text-xs"></i>
                Kembali ke Dashboard
            </a>
        </div>

        @if(session('success'))
        <div class="mb-8 p-4 bg-emerald-50 border border-emerald-100 rounded-2xl flex items-center gap-3 text-emerald-700 animate-pulse">
            <i class="fas fa-check-circle"></i>
            <span class="text-sm font-bold">{{ session('success') }}</span>
        </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($ulasan as $u)
            <div class="review-card bg-white border border-slate-100 rounded-[32px] p-8 flex flex-col justify-between relative overflow-hidden shadow-sm">
                <i class="fas fa-quote-right absolute -right-4 -bottom-4 text-slate-50 text-6xl"></i>
                
                <div>
                    <div class="flex justify-between items-start mb-6">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 avatar-gradient rounded-2xl flex items-center justify-center text-white font-bold text-lg shadow-lg shadow-slate-200">
                                {{ strtoupper(substr($u->user->NamaLengkap ?? 'U', 0, 1)) }}
                            </div>
                            <div>
                                <h3 class="font-extrabold text-slate-900 leading-none">{{ $u->user->NamaLengkap ?? 'User Terhapus' }}</h3>
                                <p class="text-slate-400 text-[11px] font-medium mt-1 italic">{{ $u->user->Email ?? '-' }}</p>
                            </div>
                        </div>
                        
                        <form action="{{ route('ulasan.destroy', $u->UlasanID) }}" method="POST" onsubmit="return confirm('Hapus ulasan ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-9 h-9 flex items-center justify-center rounded-xl bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-all">
                                <i class="fas fa-trash-alt text-xs"></i>
                            </button>
                        </form>
                    </div>

                    <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-blue-50 text-blue-700 rounded-lg mb-5">
                        <i class="fas fa-book text-[10px]"></i>
                        <span class="text-[11px] font-extrabold uppercase tracking-wide">{{ $u->buku->Judul ?? 'Buku Dihapus' }}</span>
                    </div>

                    <p class="text-slate-600 leading-relaxed text-sm font-medium italic mb-6">
                        "{{ $u->Ulasan }}"
                    </p>
                </div>

                <div class="flex items-center justify-between pt-6 border-t border-slate-50">
                    <div class="flex gap-1 text-amber-400">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="{{ $i <= $u->Rating ? 'fas fa-star' : 'far fa-star text-slate-200' }} text-xs"></i>
                        @endfor
                    </div>
                    <span class="text-[11px] font-black text-slate-400 uppercase tracking-tighter">
                        Skor: <span class="text-slate-900">{{ $u->Rating }}.0</span> / 5.0
                    </span>
                </div>
            </div>
            @empty
            <div class="col-span-full py-20 bg-white rounded-[40px] border border-dashed border-slate-200 flex flex-col items-center justify-center text-center">
                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center text-slate-200 mb-6 text-3xl">
                    <i class="fas fa-comment-slash"></i>
                </div>
                <h3 class="text-xl font-extrabold text-slate-900">Belum Ada Feedback</h3>
                <p class="text-slate-400 mt-2 max-w-xs mx-auto text-sm font-medium">Kotak ulasan masih kosong. Ulasan pembaca akan muncul di sini setelah mereka memberikan penilaian.</p>
            </div>
            @endforelse
        </div>

        <p class="text-center text-slate-400 text-[10px] mt-12 font-extrabold uppercase tracking-[0.3em]">
            Quality Control • Perpus Kita Content Management
        </p>
    </div>

</body>
</html>