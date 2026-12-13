<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>@yield('title', 'Dashboard') - .MY.PUK</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #e0f2fe 0%, #dbeafe 45%, #eff6ff 100%);
            overflow-x: hidden;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.9);
            box-shadow: 0 8px 30px 0 rgba(30, 64, 175, 0.06);
        }
        .glass-sidebar {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255, 255, 255, 0.8);
        }
        #sidebar {
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            width: 260px;
            z-index: 100;
        }
        @media (max-width: 1023px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.sidebar-open { transform: translateX(0); box-shadow: 0 0 50px rgba(0,0,0,0.15); }
            .main-content { margin-left: 0 !important; width: 100% !important; padding-top: 70px !important; }
        }
        @media (min-width: 1024px) {
            #sidebar { transform: translateX(0) !important; }
            .main-content { margin-left: 260px !important; }
        }
    </style>
</head>
<body class="min-h-screen text-slate-700 antialiased selection:bg-blue-600 selection:text-white">

    <div id="sidebar-overlay" onclick="closeSidebar()" class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs z-50 transition-opacity hidden opacity-0"></div>

    @if(Auth::check())
    <!-- Mobile Topbar -->
    <header class="lg:hidden fixed top-0 left-0 right-0 h-16 glass-card px-4 flex items-center justify-between z-40 border-b border-white/80">
        <button type="button" onclick="openSidebar()" class="p-2 rounded-xl bg-white/80 border border-slate-200 text-slate-700 active:scale-95 transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 bg-gradient-to-tr from-blue-700 to-blue-500 rounded-xl flex items-center justify-center text-white font-bold text-sm">S</div>
<span class="text-xl font-black bg-gradient-to-r from-blue-700 to-blue-500 bg-clip-text text-transparent">
    MY.PUK
</span>        </div>
        <div class="w-9 h-9 rounded-full bg-blue-100 flex items-center justify-center text-blue-800 font-bold text-xs">
            {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
        </div>
    </header>

    <!-- Sidebar Admin -->
    <aside id="sidebar" class="glass-sidebar flex flex-col justify-between p-5">
        <div>
            <div class="flex items-center justify-between mb-8 pt-2">
                <div class="flex items-center gap-2.5">
                    <div class="w-10 h-10 bg-gradient-to-tr from-blue-700 to-blue-500 rounded-2xl flex items-center justify-center text-white shadow-md shadow-blue-700/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                    </div>
                    <div>
                        <span class="font-extrabold text-slate-800 text-lg tracking-tight leading-none block">MY<span class="text-blue-600">.PUK</span></span>
                        <span class="text-[9px] text-blue-800/70 font-semibold tracking-wider uppercase">PT SUAI Portal</span>
                    </div>
                </div>
                <button type="button" onclick="closeSidebar()" class="lg:hidden p-1.5 text-slate-400 hover:text-slate-700 rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <nav class="space-y-2">
    <!-- Menu 1: Dashboard Utama -->
    <a href="{{ route('admin.dashboard') }}" 
       class="flex items-center gap-3 px-4 py-3 rounded-2xl font-semibold text-xs transition duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-blue-700 to-blue-500 text-white shadow-md shadow-blue-700/20' : 'text-slate-600 hover:bg-white/60 hover:text-blue-700' }}">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
        </svg>
        Dashboard
    </a>

    <!-- Menu 2: Data Anggota KTA -->
    <a href="{{ route('member.index') }}" 
       class="flex items-center gap-3 px-4 py-3 rounded-2xl font-semibold text-xs transition duration-200 {{ request()->routeIs('member.*') ? 'bg-gradient-to-r from-blue-700 to-blue-500 text-white shadow-md shadow-blue-700/20' : 'text-slate-600 hover:bg-white/60 hover:text-blue-700' }}">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
        </svg>
        Data Anggota KTA
    </a>

    <!-- Menu 3: Struktur Organisasi -->
    <a href="{{ route('admin.organization.index') }}" 
       class="flex items-center gap-3 px-4 py-3 rounded-2xl font-semibold text-xs transition duration-200 {{ request()->routeIs('admin.organization.*') ? 'bg-gradient-to-r from-blue-700 to-blue-500 text-white shadow-md shadow-blue-700/20' : 'text-slate-600 hover:bg-white/60 hover:text-blue-700' }}">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
        </svg>
        Struktur Organisasi
    </a>

    <!-- Menu 4: Laporan Keuangan -->
    <a href="{{ route('admin.finance.index') }}" 
       class="flex items-center gap-3 px-4 py-3 rounded-2xl font-semibold text-xs transition duration-200 {{ request()->routeIs('admin.finance.*') ? 'bg-gradient-to-r from-blue-700 to-blue-500 text-white shadow-md shadow-blue-700/20' : 'text-slate-600 hover:bg-white/60 hover:text-blue-700' }}">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        Laporan Keuangan
    </a>

    <!-- Menu 5: Kegiatan PUK -->
    <a href="{{ route('admin.activity.index') }}" 
       class="flex items-center gap-3 px-4 py-3 rounded-2xl font-semibold text-xs transition duration-200 {{ request()->routeIs('admin.activity.*') ? 'bg-gradient-to-r from-blue-700 to-blue-500 text-white shadow-md shadow-blue-700/20' : 'text-slate-600 hover:bg-white/60 hover:text-blue-700' }}">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
        </svg>
        Kegiatan PUK
    </a>
</nav>
        </div>

        <div class="pt-4 border-t border-slate-200/60 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-800 font-bold text-xs">
                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                </div>
                <div>
                    <div class="font-bold text-xs text-slate-800 leading-tight">{{ Auth::user()->name ?? 'Admin SUAI' }}</div>
                    <div class="text-[10px] text-slate-400 truncate max-w-[110px]">{{ Auth::user()->email ?? 'admin@suai.com' }}</div>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" title="Keluar" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50/70 rounded-xl transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                </button>
            </form>
        </div>
    </aside>
    @endif

    <div class="flex min-h-screen relative">
        <main class="main-content flex-1 p-4 sm:p-6 lg:p-8 min-w-0 {{ !Auth::check() ? '!ml-0' : '' }}">
            @yield('content')
        </main>
    </div>

    <script>
        function openSidebar() {
            document.getElementById('sidebar')?.classList.add('sidebar-open');
            const overlay = document.getElementById('sidebar-overlay');
            if(overlay) {
                overlay.classList.remove('hidden');
                setTimeout(() => overlay.classList.remove('opacity-0'), 10);
            }
        }
        function closeSidebar() {
            document.getElementById('sidebar')?.classList.remove('sidebar-open');
            const overlay = document.getElementById('sidebar-overlay');
            if(overlay) {
                overlay.classList.add('opacity-0');
                setTimeout(() => overlay.classList.add('hidden'), 300);
            }
        }
    </script>
</body>
</html>