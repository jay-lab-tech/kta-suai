<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Karyawan') - my.PUK PT SUAI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .glass-box {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-blue-50/40 to-slate-100 text-slate-800 min-h-screen flex flex-col md:flex-row antialiased">

    <!-- ================= TOMBOL HAMBURGER MOBILE ================= -->
    <div class="md:hidden flex items-center justify-between bg-white/90 border-b border-slate-200 p-4 sticky top-0 z-40">
        <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-xl bg-blue-700 text-white flex items-center justify-center font-black text-xs">PUK</div>
            <span class="text-sm font-black text-blue-900">my.<span class="text-blue-600">PUK</span></span>
        </div>
        <button onclick="toggleSidebar()" class="p-2 text-slate-600 hover:text-blue-700 rounded-xl bg-slate-100 transition cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>
    </div>

    <!-- Backdrop Hitam saat Sidebar Terbuka di HP -->
    <div id="sidebar-backdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/40 z-40 hidden md:hidden backdrop-blur-xs"></div>

    <!-- ================= SIDEBAR KARYAWAN ================= -->
    <aside id="sidebar" class="fixed md:static inset-y-0 left-0 z-50 w-64 bg-white/95 md:bg-white/90 border-r border-slate-200/80 p-5 flex flex-col justify-between shrink-0 min-h-screen transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out shadow-xl md:shadow-none">
        <div class="space-y-6">
            <!-- Brand / Logo (Desktop) -->
            <div class="hidden md:flex items-center gap-3 px-2">
                <div class="w-9 h-9 rounded-xl bg-blue-700 text-white flex items-center justify-center font-black text-sm shadow-sm">
                    PUK
                </div>
                <div>
                    <h1 class="text-base font-black text-blue-900 leading-tight">my.<span class="text-blue-600">PUK</span></h1>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Portal Karyawan SUAI</p>
                </div>
            </div>

            <!-- Kartu Info Login Karyawan -->
            <div class="p-3.5 rounded-2xl bg-blue-50/80 border border-blue-100 flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-blue-700 text-white flex items-center justify-center font-bold text-xs shrink-0 shadow-2xs">
                    {{ strtoupper(substr($member->nama ?? 'U', 0, 1)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-bold text-slate-800 truncate">{{ $member->nama ?? 'Karyawan SUAI' }}</p>
                    <p class="text-[10px] text-blue-600 font-semibold truncate">NIK: {{ $member->nik ?? '-' }}</p>
                </div>
            </div>

            <!-- Navigasi Menu Sidebar -->
            <nav class="space-y-1.5 text-xs font-bold">
                <a href="{{ route('portal.dashboard') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('portal.dashboard') ? 'bg-blue-700 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Dashboard
                </a>

                <a href="{{ route('portal.card') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('portal.card') ? 'bg-blue-700 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                    KTA Saya
                </a>

                <a href="{{ route('portal.organization') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('portal.organization') ? 'bg-blue-700 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Struktur PUK
                </a>

                <a href="{{ route('portal.finance') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('portal.finance') ? 'bg-blue-700 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Kas Serikat
                </a>

                <a href="{{ route('portal.activity') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('portal.activity*') ? 'bg-blue-700 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                    Kegiatan & Warta
                </a>
            </nav>
        </div>

        <!-- Tombol Keluar -->
        <div class="p-4 border-t border-slate-100">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                Keluar Sesi
            </button>
        </form>
    </div>
</aside>
    

    <!-- ================= AREA KONTEN UTAMA ================= -->
    <main class="flex-1 p-5 sm:p-8 overflow-y-auto">
        @yield('portal-content')
    </main>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }
    </script>
</body>
</html>