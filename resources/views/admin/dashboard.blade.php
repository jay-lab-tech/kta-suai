@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')
<div class="w-full space-y-6">
    <!-- Header Welcome -->
    <div class="glass-card p-6 sm:p-8 rounded-3xl relative overflow-hidden bg-gradient-to-r from-blue-900/90 via-blue-800/80 to-blue-600/70 text-white">
        <div class="relative z-10">
            <span class="text-[11px] font-bold tracking-wider uppercase bg-white/20 px-3 py-1 rounded-full">Portal Administrasi PUK</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold mt-3">Selamat Datang, Pengurus SP TSK-SPSI!</h1>
            <p class="text-xs sm:text-sm text-blue-100 mt-1 max-w-2xl">
                Sistem Informasi Digitalisasi KTA & Portal Resmi Serikat Pekerja PT Subang Autocomp Indonesia.
            </p>
        </div>
    </div>

    <!-- Ringkasan Statistik Global -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1: Anggota KTA -->
        <a href="{{ route('member.index') }}" class="glass-card p-5 rounded-3xl hover:border-blue-500/50 transition duration-200 block group">
            <span class="text-[10px] font-bold uppercase text-slate-400">Total Anggota KTA</span>
            <div class="text-2xl font-black text-slate-800 mt-1">{{ $totalMembers }}</div>
            <p class="text-[11px] text-blue-600 font-semibold mt-2 group-hover:underline">Buka Data Anggota →</p>
        </a>

        <!-- Card 2: Saldo Kas -->
        <a href="{{ route('admin.finance.index') }}" class="glass-card p-5 rounded-3xl hover:border-blue-500/50 transition duration-200 block group">
            <span class="text-[10px] font-bold uppercase text-slate-400">Saldo Kas Serikat</span>
            <div class="text-xl font-black text-emerald-600 mt-1">Rp {{ number_format($saldo, 0, ',', '.') }}</div>
            <p class="text-[11px] text-emerald-600 font-semibold mt-2 group-hover:underline">Lihat Buku Kas →</p>
        </a>

        <!-- Card 3: Pengurus PUK -->
        <a href="{{ route('admin.organization.index') }}" class="glass-card p-5 rounded-3xl hover:border-blue-500/50 transition duration-200 block group">
            <span class="text-[10px] font-bold uppercase text-slate-400">Struktur Pengurus</span>
            <div class="text-2xl font-black text-slate-800 mt-1">{{ $totalPengurus }}</div>
            <p class="text-[11px] text-blue-600 font-semibold mt-2 group-hover:underline">Kelola Bagan PUK →</p>
        </a>

        <!-- Card 4: Gender Rasio -->
        <div class="glass-card p-5 rounded-3xl">
            <span class="text-[10px] font-bold uppercase text-slate-400">Komposisi Karyawan</span>
            <div class="flex items-center gap-3 mt-1 text-xs font-bold text-slate-700">
                <span class="text-sky-600">♂ {{ $totalLaki }} Pria</span>
                <span>•</span>
                <span class="text-pink-600">♀ {{ $totalPerempuan }} Wanita</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-2">Terdaftar resmi di database</p>
        </div>
    </div>

    <!-- Agenda Terkini -->
    <div class="glass-card rounded-3xl p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-extrabold text-slate-800 uppercase tracking-wide">Agenda Kegiatan Terbaru</h2>
            <a href="{{ route('admin.activity.index') }}" class="text-xs text-blue-700 font-bold hover:underline">Kelola Agenda →</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @forelse($recentActivities as $act)
                <div class="p-4 rounded-2xl bg-white/60 border border-white/80">
                    <span class="text-[10px] font-bold text-blue-700">{{ \Carbon\Carbon::parse($act->tanggal_kegiatan)->format('d M Y') }}</span>
                    <h3 class="font-extrabold text-slate-800 text-xs mt-1">{{ $act->judul }}</h3>
                    <p class="text-[11px] text-slate-500 line-clamp-2 mt-1">{{ $act->deskripsi }}</p>
                </div>
            @empty
                <div class="col-span-3 text-center py-6 text-slate-400 text-xs">Belum ada agenda kegiatan yang diterbitkan.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection