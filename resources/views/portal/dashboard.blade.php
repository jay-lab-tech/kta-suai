@extends('portal.layout')
@section('title', 'Dashboard Karyawan')

@section('portal-content')
<div class="w-full max-w-6xl mx-auto space-y-6">
    <!-- Banner Sambutan -->
    <div class="glass-box p-6 sm:p-8 rounded-3xl bg-gradient-to-r from-blue-700 to-blue-600 text-white shadow-md relative overflow-hidden">
        <div class="relative z-10 space-y-1.5">
            <span class="text-[10px] font-extrabold uppercase tracking-wider bg-white/20 px-2.5 py-0.5 rounded-full inline-block">
                Selamat Datang Anggota Serikat
            </span>
            <h1 class="text-xl sm:text-2xl font-black">{{ $member->nama }}</h1>
            <p class="text-xs text-blue-100 max-w-xl">
                Nomor KTA: <span class="font-extrabold text-white tracking-wider">{{ $member->nomor_kta }}</span> | NIK: {{ $member->nik }}
            </p>
        </div>
        <div class="absolute -right-6 -bottom-6 w-36 h-36 bg-white/10 rounded-full blur-xl pointer-events-none"></div>
    </div>

    <!-- Ringkasan Statistik Singkat -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="glass-box p-4 rounded-2xl bg-white flex items-center justify-between">
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase">Status Keanggotaan</p>
                <p class="text-sm font-extrabold text-emerald-600 mt-0.5">Aktif / Terdaftar</p>
            </div>
            <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-xs">
                ✓
            </div>
        </div>

        <div class="glass-box p-4 rounded-2xl bg-white flex items-center justify-between">
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase">Agenda Mendatang</p>
                <p class="text-sm font-extrabold text-amber-600 mt-0.5">{{ count($upcomingAgendas) }} Kegiatan</p>
            </div>
            <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-xs">
                📅
            </div>
        </div>

        <div class="glass-box p-4 rounded-2xl bg-white flex items-center justify-between">
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase">Saldo Kas Serikat</p>
                <p class="text-sm font-extrabold text-blue-700 mt-0.5">Rp {{ number_format($saldoKas, 0, ',', '.') }}</p>
            </div>
            <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center font-bold text-xs">
                💰
            </div>
        </div>
    </div>

    <!-- Konten Dashboard: Dua Kolom (Agenda & Warta Singkat) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Kolom Kiri: Agenda Mendatang (5 Kolom) -->
        <div class="lg:col-span-5 space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-xs font-black text-slate-700 uppercase tracking-wider flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span> Agenda Terdekat
                </h2>
                <a href="{{ route('portal.activity') }}" class="text-[11px] font-bold text-blue-700 hover:underline">Lihat Semua →</a>
            </div>

            <div class="space-y-2.5">
                @forelse($upcomingAgendas as $agenda)
                    <div class="glass-box p-3.5 rounded-2xl bg-white border border-slate-100 flex items-start gap-3 shadow-2xs">
                        <div class="bg-blue-700 text-white rounded-xl p-2 text-center min-w-[45px] shrink-0">
                            <span class="block text-xs font-black leading-none">{{ \Carbon\Carbon::parse($agenda->tanggal_kegiatan)->format('d') }}</span>
                            <span class="block text-[8px] uppercase font-bold mt-0.5">{{ \Carbon\Carbon::parse($agenda->tanggal_kegiatan)->format('M') }}</span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="text-xs font-extrabold text-slate-800 truncate">{{ $agenda->judul }}</h3>
                            <p class="text-[10px] text-slate-400 mt-0.5 truncate">📍 {{ $agenda->lokasi }}</p>
                        </div>
                    </div>
                @empty
                    <div class="glass-box p-5 rounded-2xl text-center text-xs text-slate-400 bg-white">
                        Tidak ada agenda terdekat.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Kolom Kanan: Warta & Artikel Terbaru (7 Kolom) -->
        <div class="lg:col-span-7 space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-xs font-black text-slate-700 uppercase tracking-wider flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-blue-600"></span> Warta Terbaru PUK
                </h2>
                <a href="{{ route('portal.activity') }}" class="text-[11px] font-bold text-blue-700 hover:underline">Semua Warta →</a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @forelse($latestArticles as $art)
                    <div class="glass-box p-3.5 rounded-2xl bg-white border border-slate-100 flex flex-col justify-between shadow-2xs">
                        <div>
                            @if($art->foto)
                                <img src="{{ asset('storage/' . $art->foto) }}" class="w-full h-28 object-cover rounded-xl mb-2">
                            @else
                                <div class="w-full h-28 bg-slate-100 rounded-xl mb-2 flex items-center justify-center text-[10px] text-slate-400 font-bold">
                                    Dokumentasi PUK
                                </div>
                            @endif
                            <span class="text-[9px] font-bold text-blue-700">{{ \Carbon\Carbon::parse($art->tanggal_kegiatan)->format('d M Y') }}</span>
                            <h3 class="text-xs font-extrabold text-slate-800 line-clamp-1 mt-0.5">{{ $art->judul }}</h3>
                            <p class="text-[10px] text-slate-500 line-clamp-2 mt-1">{{ $art->deskripsi }}</p>
                        </div>
                        <a href="{{ route('portal.activity.show', $art->id) }}" class="text-[10px] font-bold text-blue-700 hover:underline pt-2 mt-2 border-t border-slate-50 block">
                            Baca Selengkapnya →
                        </a>
                    </div>
                @empty
                    <div class="col-span-2 glass-box p-5 rounded-2xl text-center text-xs text-slate-400 bg-white">
                        Belum ada warta terbaru.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection