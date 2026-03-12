<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Perpus Kita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: radial-gradient(circle at bottom left, #eff6ff, #f8fafc);
        }
        .register-box {
            animation: fadeIn 0.7s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6 py-12">

    <div class="register-box w-full max-w-[550px]">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-14 h-14 bg-blue-600 rounded-2xl text-white shadow-xl shadow-blue-100 mb-4">
                <i class="fas fa-user-plus text-xl"></i>
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tighter italic">Perpus Kita</h1>
            <p class="text-slate-400 text-[10px] font-bold uppercase tracking-[0.3em] mt-1">Join Our Community</p>
        </div>

        <div class="bg-white rounded-[3rem] shadow-2xl shadow-slate-200/50 border border-slate-100 p-8 md:p-12 relative overflow-hidden">
            <div class="absolute bottom-0 left-0 w-40 h-40 bg-blue-50/50 rounded-full -ml-20 -mb-20"></div>

            <div class="relative">
                <h2 class="text-xl font-extrabold text-slate-800 mb-2">Buat Akun Baru</h2>
                <p class="text-slate-400 text-xs font-medium mb-8">Lengkapi data diri Anda untuk mengakses ribuan koleksi buku.</p>

                <form action="{{ url('/register') }}" method="POST" class="space-y-5">
                    @csrf
                    <input type="hidden" name="role" value="peminjam">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Username</label>
                            <input type="text" name="Username" value="{{ old('Username') }}"
                                class="w-full px-5 py-3.5 bg-slate-50 border border-slate-100 rounded-2xl outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white transition-all font-semibold text-slate-700 placeholder-slate-300 text-sm" 
                                placeholder="alex123" required>
                            @error('Username') <p class="text-[10px] text-rose-500 font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Email</label>
                            <input type="email" name="Email" value="{{ old('Email') }}"
                                class="w-full px-5 py-3.5 bg-slate-50 border border-slate-100 rounded-2xl outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white transition-all font-semibold text-slate-700 placeholder-slate-300 text-sm" 
                                placeholder="name@email.com" required>
                            @error('Email') <p class="text-[10px] text-rose-500 font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Password</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-slate-300 group-focus-within:text-blue-500 transition-colors"></i>
                            </div>
                            <input type="password" name="Password" 
                                class="w-full pl-12 pr-5 py-3.5 bg-slate-50 border border-slate-100 rounded-2xl outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white transition-all font-semibold text-slate-700 placeholder-slate-300 text-sm" 
                                placeholder="Minimal 8 karakter" required>
                        </div>
                        @error('Password') <p class="text-[10px] text-rose-500 font-bold mt-1 ml-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nama Lengkap</label>
                        <input type="text" name="NamaLengkap" value="{{ old('NamaLengkap') }}"
                            class="w-full px-5 py-3.5 bg-slate-50 border border-slate-100 rounded-2xl outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white transition-all font-semibold text-slate-700 placeholder-slate-300 text-sm" 
                            placeholder="Masukkan nama lengkap Anda" required>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Alamat Domisili</label>
                        <textarea name="Alamat" rows="3" 
                            class="w-full px-5 py-3.5 bg-slate-50 border border-slate-100 rounded-2xl outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white transition-all font-semibold text-slate-700 placeholder-slate-300 text-sm resize-none" 
                            placeholder="Contoh: Jl. Anggrek No. 12, Kota..." required>{{ old('Alamat') }}</textarea>
                    </div>

                    <button type="submit" 
                        class="w-full bg-slate-900 hover:bg-blue-600 text-white font-black uppercase text-[11px] tracking-[0.2em] py-5 rounded-2xl shadow-xl shadow-slate-200 hover:shadow-blue-500/20 transition-all active:scale-[0.98] mt-4">
                        Daftar Sekarang <i class="fas fa-paper-plane ml-2"></i>
                    </button>
                </form>

                <div class="mt-8 text-center border-t border-slate-50 pt-8">
                    <p class="text-xs font-bold text-slate-400">
                        Sudah memiliki akun? 
                        <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 underline underline-offset-4 ml-1">Masuk di sini</a>
                    </p>
                </div>
            </div>
        </div>

        <p class="text-center mt-8 text-[9px] font-bold text-slate-400 uppercase tracking-[0.4em]">
            &copy; 2026 Perpus Kita &bull; Secure Registration
        </p>
    </div>

</body>
</html>