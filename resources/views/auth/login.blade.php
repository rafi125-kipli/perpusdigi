<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Perpus Kita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: radial-gradient(circle at top right, #eff6ff, #f8fafc);
        }
        .login-box {
            animation: slideUp 0.6s ease-out;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <div class="login-box w-full max-w-[440px]">
        <div class="text-center mb-10">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-600 rounded-[2rem] text-white shadow-xl shadow-blue-200 mb-4">
                <i class="fas fa-book-open text-2xl"></i>
            </div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tighter italic">Perpus Kita</h1>
            <p class="text-slate-400 text-sm font-semibold mt-1 uppercase tracking-widest">Digital Library Portal</p>
        </div>

        <div class="bg-white rounded-[3rem] shadow-2xl shadow-slate-200/60 border border-slate-100 p-10 md:p-12 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-blue-50 rounded-full -mr-16 -mt-16 opacity-50"></div>

            <h2 class="text-xl font-extrabold text-slate-800 mb-8 relative">Selamat Datang</h2>

            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-100 rounded-2xl flex items-center gap-3 text-emerald-600">
                    <i class="fas fa-check-circle"></i>
                    <p class="text-xs font-bold uppercase tracking-tight">{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 bg-rose-50 border border-rose-100 rounded-2xl flex items-center gap-3 text-rose-600">
                    <i class="fas fa-exclamation-circle"></i>
                    <p class="text-xs font-bold uppercase tracking-tight">{{ session('error') }}</p>
                </div>
            @endif

            <form action="{{ url('/login') }}" method="POST" class="space-y-6 relative">
                @csrf
                
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Username Pengguna</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                            <i class="fas fa-user text-slate-300 group-focus-within:text-blue-500 transition-colors"></i>
                        </div>
                        <input type="text" name="Username" 
                            class="w-full pl-12 pr-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white transition-all font-semibold text-slate-700 placeholder-slate-300 text-sm" 
                            placeholder="Masukkan username anda" required>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Kata Sandi</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-slate-300 group-focus-within:text-blue-500 transition-colors"></i>
                        </div>
                        <input type="password" name="Password" 
                            class="w-full pl-12 pr-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white transition-all font-semibold text-slate-700 placeholder-slate-300 text-sm" 
                            placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" 
                    class="w-full bg-slate-900 hover:bg-blue-600 text-white font-black uppercase text-[11px] tracking-[0.2em] py-5 rounded-2xl shadow-xl shadow-slate-200 hover:shadow-blue-500/20 transition-all active:scale-[0.98]">
                    Masuk Sekarang <i class="fas fa-arrow-right ml-2"></i>
                </button>
            </form>

            <div class="mt-10 text-center">
                <p class="text-sm font-bold text-slate-400">
                    Belum punya akun? 
                    <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-700 underline underline-offset-4 ml-1">Daftar Akun</a>
                </p>
            </div>
        </div>

        <p class="text-center mt-8 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
            &copy; 2026 Perpus Kita System. All Rights Reserved.
        </p>
    </div>

</body>
</html>