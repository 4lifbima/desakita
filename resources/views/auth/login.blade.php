<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – DESAKITA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .bg-banner {
            background-image: url('/banner.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        .bg-banner::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(160deg, rgba(34,90,42,0.82) 0%, rgba(20,55,25,0.92) 100%);
            z-index: 0;
        }
        @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-10px)} }
        .float-anim { animation: float 4s ease-in-out infinite; }
    </style>
    <script>
        tailwind.config = { theme: { extend: { colors: { primary: '#34613B', secondary: '#4CAF50' } } } }
    </script>
</head>
<body class="min-h-screen flex">

    {{-- Left Panel --}}
    <div class="hidden lg:flex w-1/2 bg-banner flex-col items-center justify-center p-12 relative overflow-hidden">
        {{-- Decorative circles --}}
        <div class="absolute -top-20 -left-20 w-64 h-64 rounded-full bg-white/5"></div>
        <div class="absolute -bottom-20 -right-20 w-80 h-80 rounded-full bg-white/5"></div>

        <div class="relative z-10 text-center">
            <div class="w-20 h-20 rounded-3xl bg-white/10 border border-white/20 flex items-center justify-center mx-auto mb-6 float-anim">
                <iconify-icon icon="solar:leaf-bold" width="40" class="text-green-300"></iconify-icon>
            </div>
            <h1 class="text-4xl font-bold text-white mb-3">DESAKITA</h1>
            <p class="text-green-200 text-lg font-light">Sistem Informasi Manajemen Desa</p>

            <div class="mt-12 grid grid-cols-2 gap-4 max-w-sm mx-auto">
                @foreach([['solar:users-group-rounded-linear','Manajemen Penduduk'],['solar:wallet-money-linear','Keuangan Desa'],['solar:building-linear','Inventaris Aset'],['solar:file-text-linear','Laporan Otomatis']] as $f)
                <div class="bg-white/10 border border-white/15 rounded-2xl p-4 flex items-center gap-3 text-left">
                    <div class="w-8 h-8 bg-white/15 rounded-lg flex items-center justify-center flex-shrink-0">
                        <iconify-icon icon="{{ $f[0] }}" width="16" class="text-green-200"></iconify-icon>
                    </div>
                    <span class="text-xs text-white/80 font-medium leading-tight">{{ $f[1] }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Right Panel (Login Form) --}}
    <div class="flex-1 flex items-center justify-center p-8 bg-gray-50">
        <div class="w-full max-w-md">
            {{-- Mobile Logo --}}
            <div class="lg:hidden flex justify-center mb-8">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center">
                        <iconify-icon icon="solar:leaf-bold" width="22" class="text-white"></iconify-icon>
                    </div>
                    <span class="text-xl font-bold text-primary">DESAKITA</span>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/80 p-8 border border-gray-100">
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900">Selamat Datang!</h2>
                    <p class="text-gray-500 text-sm mt-1">Masuk ke sistem manajemen desa Anda</p>
                </div>

                @if($errors->any())
                <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 flex items-start gap-3">
                    <iconify-icon icon="solar:danger-circle-linear" width="20" class="text-red-500 flex-shrink-0 mt-0.5"></iconify-icon>
                    <div class="text-sm text-red-700">
                        @foreach($errors->all() as $err) <p>{{ $err }}</p> @endforeach
                    </div>
                </div>
                @endif

                @if(session('success'))
                <div class="mb-5 p-4 rounded-xl bg-green-50 border border-green-200 text-sm text-green-700 flex items-center gap-2">
                    <iconify-icon icon="solar:check-circle-linear" width="18" class="text-green-500"></iconify-icon>
                    {{ session('success') }}
                </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Username / Email</label>
                        <div class="relative">
                            <iconify-icon icon="solar:user-linear" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400" width="18"></iconify-icon>
                            <input type="text" name="login" value="{{ old('login') }}" required
                                class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all @error('login') border-red-400 bg-red-50 @enderror"
                                placeholder="Username atau email Anda">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Password</label>
                        <div class="relative">
                            <iconify-icon icon="solar:lock-password-linear" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400" width="18"></iconify-icon>
                            <input type="password" name="password" id="pwd" required
                                class="w-full pl-10 pr-12 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
                                placeholder="••••••••">
                            <button type="button" onclick="togglePwd()" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                <iconify-icon icon="solar:eye-linear" id="eyeIcon" width="18"></iconify-icon>
                            </button>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 text-primary focus:ring-primary">
                            <span class="text-sm text-gray-600">Ingat saya</span>
                        </label>
                    </div>
                    <button type="submit" class="w-full py-3 bg-primary text-white font-semibold rounded-xl hover:bg-primary/90 focus:ring-4 focus:ring-primary/20 transition-all shadow-md shadow-primary/25 flex items-center justify-center gap-2">
                        <iconify-icon icon="solar:login-2-linear" width="20"></iconify-icon>
                        Masuk ke Sistem
                    </button>
                </form>

                <div class="mt-6 pt-5 border-t border-gray-100 text-center">
                    <p class="text-xs text-gray-400">© {{ date('Y') }} DESAKITA – Sistem Informasi Manajemen Desa</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePwd() {
            const pwd = document.getElementById('pwd');
            const icon = document.getElementById('eyeIcon');
            if (pwd.type === 'password') {
                pwd.type = 'text';
                icon.setAttribute('icon', 'solar:eye-closed-linear');
            } else {
                pwd.type = 'password';
                icon.setAttribute('icon', 'solar:eye-linear');
            }
        }
    </script>
</body>
</html>
