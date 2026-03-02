<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') – DESAKITA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    {{-- DataTables --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; -webkit-font-smoothing: antialiased; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #E5E7EB; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #D1D5DB; }
        .glass-panel { background: rgba(255,255,255,0.85); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); }
        .sidebar-gradient { background: linear-gradient(180deg, #34613B 0%, #2E5735 100%); }
        .nav-active { background: rgba(255,255,255,0.12) !important; color: #fff !important; border: 1px solid rgba(255,255,255,0.08); }
        /* DataTables custom styling */
        table.dataTable { border-collapse: collapse !important; }
        table.dataTable thead th { border-bottom: 1px solid #F3F4F6 !important; background: #FAFAFA !important; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.06em; color: #6B7280; font-weight: 500; padding: 1rem 1.25rem !important; }
        table.dataTable tbody tr { transition: background 0.15s; }
        table.dataTable tbody tr:hover { background: #fafafa; }
        table.dataTable tbody td { padding: 0.875rem 1.25rem !important; border-bottom: 1px solid #F3F4F6 !important; font-size: 0.875rem; color: #374151; vertical-align: middle; }
        div.dataTables_wrapper div.dataTables_length,
        div.dataTables_wrapper div.dataTables_filter,
        div.dataTables_wrapper div.dataTables_info,
        div.dataTables_wrapper div.dataTables_paginate { font-size: 0.8rem; color: #6B7280; }
        div.dataTables_wrapper div.dataTables_filter input { border: 1px solid #E5E7EB; border-radius: 0.5rem; padding: 0.375rem 0.75rem; font-size: 0.875rem; outline: none; }
        div.dataTables_wrapper div.dataTables_paginate .paginate_button.current { background: #34613B !important; border-color: #34613B !important; color: #fff !important; border-radius: 0.375rem; }
        div.dataTables_wrapper div.dataTables_paginate .paginate_button:hover { background: #f0fdf4 !important; border-color: #34613B !important; color: #34613B !important; border-radius: 0.375rem; }
        @keyframes draw { from { stroke-dashoffset: 1000; } to { stroke-dashoffset: 0; } }
        .animate-draw { stroke-dasharray: 1000; stroke-dashoffset: 1000; animation: draw 2s ease-out forwards; }
        /* Toast notification */
        #toast { transition: all 0.3s ease; }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { primary: '#34613B', secondary: '#4CAF50', accent: '#FF9800' },
                    fontSize: { xxs: '0.65rem' }
                }
            }
        }
    </script>
    @stack('styles')
</head>
<body class="bg-gray-50 text-gray-700 h-screen flex overflow-hidden selection:bg-primary/20 selection:text-primary">

    {{-- Toast Notification --}}
    @if(session('success') || session('error') || session('info'))
    <div id="toast" class="fixed top-4 right-4 z-[9999] flex items-center gap-3 px-4 py-3 rounded-xl shadow-lg border max-w-sm
        {{ session('success') ? 'bg-green-50 text-green-800 border-green-200' : (session('error') ? 'bg-red-50 text-red-800 border-red-200' : 'bg-blue-50 text-blue-800 border-blue-200') }}">
        <iconify-icon icon="{{ session('success') ? 'solar:check-circle-bold' : (session('error') ? 'solar:close-circle-bold' : 'solar:info-circle-bold') }}" width="20"></iconify-icon>
        <span class="text-sm font-medium">{{ session('success') ?? session('error') ?? session('info') }}</span>
        <button onclick="this.parentElement.remove()" class="ml-auto opacity-60 hover:opacity-100"><iconify-icon icon="solar:close-linear" width="16"></iconify-icon></button>
    </div>
    <script>setTimeout(() => { const t = document.getElementById('toast'); if(t) t.remove(); }, 5000);</script>
    @endif

    {{-- Mobile Sidebar Backdrop --}}
    <div id="backdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-black/20 backdrop-blur-sm z-40 hidden lg:hidden"></div>

    {{-- Sidebar --}}
    <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-50 w-64 sidebar-gradient text-white transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out flex flex-col shadow-2xl lg:shadow-none">
        {{-- Logo --}}
        <div class="h-[70px] flex items-center px-6 border-b border-white/10 flex-shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center">
                    <iconify-icon icon="solar:leaf-bold" width="20" class="text-secondary"></iconify-icon>
                </div>
                <div>
                    <span class="text-lg font-bold tracking-tight text-white">DESAKITA</span>
                    <p class="text-[10px] text-white/50 leading-none">Sistem Informasi Desa</p>
                </div>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-3 py-5 space-y-0.5 overflow-y-auto">
            <p class="text-xxs font-semibold text-white/40 uppercase tracking-widest mb-3 px-3">Menu Utama</p>

            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-white/70 hover:text-white hover:bg-white/8 transition-all {{ request()->routeIs('admin.dashboard') ? 'nav-active' : '' }}">
                <iconify-icon icon="solar:widget-2-linear" width="18"></iconify-icon>
                <span class="text-sm font-medium">Dashboard</span>
            </a>

            <a href="{{ route('admin.penduduk.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-white/70 hover:text-white hover:bg-white/8 transition-all {{ request()->routeIs('admin.penduduk.*') ? 'nav-active' : '' }}">
                <iconify-icon icon="solar:users-group-rounded-linear" width="18"></iconify-icon>
                <span class="text-sm font-medium">Penduduk</span>
            </a>

            <a href="{{ route('admin.aparat.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-white/70 hover:text-white hover:bg-white/8 transition-all {{ request()->routeIs('admin.aparat.*') ? 'nav-active' : '' }}">
                <iconify-icon icon="solar:user-id-linear" width="18"></iconify-icon>
                <span class="text-sm font-medium">Aparat Desa</span>
            </a>

            <a href="{{ route('admin.keuangan.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-white/70 hover:text-white hover:bg-white/8 transition-all {{ request()->routeIs('admin.keuangan.*') ? 'nav-active' : '' }}">
                <iconify-icon icon="solar:wallet-money-linear" width="18"></iconify-icon>
                <span class="text-sm font-medium">Keuangan</span>
            </a>

            <a href="{{ route('admin.aset.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-white/70 hover:text-white hover:bg-white/8 transition-all {{ request()->routeIs('admin.aset.*') ? 'nav-active' : '' }}">
                <iconify-icon icon="hugeicons:building-05" width="18"></iconify-icon>
                <span class="text-sm font-medium">Aset Desa</span>
            </a>

            <a href="{{ route('admin.lahan.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-white/70 hover:text-white hover:bg-white/8 transition-all {{ request()->routeIs('admin.lahan.*') ? 'nav-active' : '' }}">
                <iconify-icon icon="solar:map-point-linear" width="18"></iconify-icon>
                <span class="text-sm font-medium">Data Lahan</span>
            </a>

            <a href="{{ route('admin.laporan.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-white/70 hover:text-white hover:bg-white/8 transition-all {{ request()->routeIs('admin.laporan.*') ? 'nav-active' : '' }}">
                <iconify-icon icon="solar:file-text-linear" width="18"></iconify-icon>
                <span class="text-sm font-medium">Laporan</span>
            </a>

            <a href="{{ route('admin.pengaduan.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-white/70 hover:text-white hover:bg-white/8 transition-all {{ request()->routeIs('admin.pengaduan.*') ? 'nav-active' : '' }}">
                <iconify-icon icon="meteor-icons:bullhorn" width="18"></iconify-icon>
                <span class="text-sm font-medium">Pengaduan</span>
                @php $pending = \App\Models\Pengaduan::where('status','Menunggu')->count(); @endphp
                @if($pending > 0)
                <span class="ml-auto w-5 h-5 flex items-center justify-center bg-accent text-white text-[10px] font-bold rounded-full">{{ $pending }}</span>
                @endif
            </a>

            <p class="text-xxs font-semibold text-white/40 uppercase tracking-widest mt-6 mb-3 px-3">Sistem</p>

            <a href="{{ route('admin.pengaturan.profile') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-white/70 hover:text-white hover:bg-white/8 transition-all {{ request()->routeIs('admin.pengaturan.*') ? 'nav-active' : '' }}">
                <iconify-icon icon="solar:settings-linear" width="18"></iconify-icon>
                <span class="text-sm font-medium">Pengaturan</span>
            </a>

            @if(auth()->user()->hasAnyRole(['super_admin', 'admin_desa']))
            <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-white/70 hover:text-white hover:bg-white/8 transition-all {{ request()->routeIs('admin.users.*') ? 'nav-active' : '' }}">
                <iconify-icon icon="solar:shield-user-linear" width="18"></iconify-icon>
                <span class="text-sm font-medium">Manajemen User</span>
            </a>
            @endif
        </nav>

        {{-- User Card --}}
        <div class="p-3 border-t border-white/10 flex-shrink-0">
            <div class="flex items-center gap-3 p-2.5 rounded-xl bg-white/10 border border-white/10">
                <div class="w-8 h-8 rounded-full bg-secondary/20 border border-secondary/30 flex items-center justify-center text-xs font-bold text-white flex-shrink-0">
                    {{ strtoupper(substr(auth()->user()->name ?? auth()->user()->username ?? 'U', 0, 2)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name ?? auth()->user()->username }}</p>
                    <p class="text-xs text-white/50 truncate">{{ auth()->user()->role_label }}</p>
                </div>
                {{-- Logout trigger --}}
                <button type="button" onclick="document.getElementById('logoutModal').classList.remove('hidden')" class="text-white/50 hover:text-red-300 transition-colors" title="Logout">
                    <iconify-icon icon="solar:logout-2-linear" width="18"></iconify-icon>
                </button>
            </div>
        </div>
    </aside>

    {{-- Main Content --}}
    <div class="flex-1 flex flex-col h-full overflow-hidden">
        {{-- Header --}}
        <header class="glass-panel flex-shrink-0 flex h-[70px] border-b border-gray-200/60 px-6 items-center justify-between shadow-sm">
            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()" class="lg:hidden text-gray-500 hover:text-primary transition-colors">
                    <iconify-icon icon="solar:hamburger-menu-linear" width="24"></iconify-icon>
                </button>
                {{-- Breadcrumb --}}
                <nav class="hidden md:flex items-center text-sm text-gray-400 gap-1.5">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-primary cursor-pointer transition-colors">Home</a>
                    @if(View::hasSection('breadcrumb'))
                    <iconify-icon icon="solar:alt-arrow-right-linear" width="14"></iconify-icon>
                    @yield('breadcrumb')
                    @endif
                </nav>
            </div>
            <div class="flex items-center gap-3">
                {{-- Search --}}
                <div class="hidden md:flex items-center relative group">
                    <iconify-icon icon="solar:magnifer-linear" class="absolute left-3 text-gray-400 group-focus-within:text-primary transition-colors" width="16"></iconify-icon>
                    <input type="text" placeholder="Cari..." class="pl-9 pr-4 py-2 bg-gray-100/60 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary w-52 transition-all">
                </div>
                <div class="flex items-center gap-1 border-l border-gray-200 pl-3">
                    <button class="w-9 h-9 flex items-center justify-center rounded-xl text-gray-400 hover:text-primary hover:bg-primary/5 transition-colors relative">
                        <iconify-icon icon="solar:bell-bing-linear" width="20"></iconify-icon>
                        @php $notif = \App\Models\Pengaduan::where('status','Menunggu')->count(); @endphp
                        @if($notif > 0)
                        <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                        @endif
                    </button>
                </div>
            </div>
        </header>

        {{-- Page Content --}}
        <main class="flex-1 overflow-y-auto bg-gray-50">
            <div class="p-6 lg:p-8 max-w-[1400px] mx-auto">
                @yield('content')
            </div>
        </main>
    </div>

    {{-- ═══ Logout Confirmation Modal ═══ --}}
    <div id="logoutModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-[999] hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full overflow-hidden animate-in">
            <div class="p-6">
                <div class="w-14 h-14 rounded-2xl bg-red-50 border border-red-100 flex items-center justify-center mx-auto mb-4">
                    <iconify-icon icon="solar:logout-2-bold" width="28" class="text-red-500"></iconify-icon>
                </div>
                <h3 class="text-lg font-bold text-gray-900 text-center">Konfirmasi Keluar</h3>
                <p class="text-sm text-gray-500 text-center mt-1.5">Apakah Anda yakin ingin keluar dari sistem <strong class="text-primary">DESAKITA</strong>?</p>
                <div class="flex gap-3 mt-6">
                    <button onclick="document.getElementById('logoutModal').classList.add('hidden')" class="flex-1 py-2.5 border border-gray-200 rounded-xl text-sm font-semibold text-gray-600 hover:bg-gray-50 transition-colors">
                        Batal
                    </button>
                    <form method="POST" action="{{ route('logout') }}" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full py-2.5 bg-red-500 text-white rounded-xl text-sm font-semibold hover:bg-red-600 transition-colors flex items-center justify-center gap-2 shadow-md shadow-red-200">
                            <iconify-icon icon="solar:logout-2-linear" width="16"></iconify-icon>
                            Ya, Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Scripts --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('backdrop');
        function toggleSidebar() {
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }
        // CSRF token for AJAX
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
    </script>
    @stack('scripts')
</body>
</html>
