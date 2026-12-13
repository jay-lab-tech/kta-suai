@extends('portal.layout')
@section('title', 'Warta & Kegiatan Serikat')

@section('portal-content')
<div class="w-full space-y-6">
    <!-- Judul Halaman -->
    <div class="border-b border-slate-200/80 pb-4">
        <h1 class="text-xl sm:text-2xl font-black text-slate-800 tracking-tight">Informasi & Kegiatan PUK</h1>
        <p class="text-xs text-slate-500 mt-1">Jadwal agenda serikat mendatang dan rangkuman warta dokumentasi kegiatan PUK SP TSK-SPSI PT SUAI</p>
    </div>

    <!-- Grid 2 Kolom (Kiri: Agenda Mendatang, Kanan: Artikel/Warta) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- ==================== KOLOM KIRI: KEGIATAN MENDATANG (5 KOLOM) ==================== -->
        <section class="lg:col-span-5 space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                    <h2 class="text-xs sm:text-sm font-extrabold text-slate-800 uppercase tracking-wider">Kegiatan Mendatang</h2>
                </div>
                <span class="text-[10px] font-bold text-amber-700 bg-amber-50 border border-amber-200 px-2 py-0.5 rounded-full">
                    {{ $agendas->count() }} Agenda
                </span>
            </div>

            <div class="space-y-3">
                @forelse($agendas as $agenda)
                    <div class="glass-box p-4 rounded-2xl bg-white border border-slate-100/80 shadow-xs hover:shadow-md transition space-y-2.5">
                        <div class="flex items-start gap-3">
                            <!-- Kotak Tanggal -->
                            <div class="bg-gradient-to-b from-blue-700 to-blue-800 text-white rounded-xl p-2 text-center min-w-[50px] shrink-0 shadow-xs">
                                <span class="block text-sm font-black leading-none">{{ \Carbon\Carbon::parse($agenda->tanggal_kegiatan)->format('d') }}</span>
                                <span class="block text-[9px] uppercase font-bold mt-0.5 tracking-wider">{{ \Carbon\Carbon::parse($agenda->tanggal_kegiatan)->format('M') }}</span>
                            </div>

                            <!-- Info Singkat -->
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5 mb-1">
                                    <span class="text-[9px] font-extrabold text-amber-700 bg-amber-50 border border-amber-200/80 px-1.5 py-0.5 rounded uppercase">
                                        {{ $agenda->status ?? 'Mendatang' }}
                                    </span>
                                    <span class="text-[10px] font-medium text-slate-400 truncate">
                                        {{ \Carbon\Carbon::parse($agenda->tanggal_kegiatan)->format('Y') }}
                                    </span>
                                </div>
                                <h3 class="text-xs font-extrabold text-slate-800 leading-snug">
                                    {{ $agenda->judul }}
                                </h3>
                            </div>
                        </div>

                        <p class="text-[11px] text-slate-600 leading-relaxed line-clamp-3 pl-0.5">
                            {{ $agenda->deskripsi }}
                        </p>

                        <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-[10px] text-slate-400">
                            <span class="truncate max-w-[220px]">📍 {{ $agenda->lokasi }}</span>
                        </div>
                    </div>
                @empty
                    <div class="glass-box p-6 rounded-2xl text-center text-xs text-slate-400 bg-white">
                        Belum ada jadwal kegiatan mendatang.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- ==================== KOLOM KANAN: ARTIKEL / KEGIATAN PUK (7 KOLOM) ==================== -->
        <section class="lg:col-span-7 space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                    <h2 class="text-xs sm:text-sm font-extrabold text-slate-800 uppercase tracking-wider">Artikel / Kegiatan PUK</h2>
                </div>
                <span class="text-[10px] font-bold text-blue-700 bg-blue-50 border border-blue-200 px-2 py-0.5 rounded-full">
                    {{ $artikels->count() }} Berita
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-stretch">
                @forelse($artikels as $art)
                    <div class="glass-box rounded-2xl overflow-hidden flex flex-col justify-between bg-white border border-slate-100 shadow-xs hover:shadow-md transition">
                        <div>
                            <!-- Foto Dokumentasi -->
                            <div class="w-full h-40 bg-slate-100 overflow-hidden relative">
                                @if($art->foto)
                                    <img src="{{ asset('storage/' . $art->foto) }}" alt="{{ $art->judul }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center text-slate-400 bg-slate-50 p-3 text-center">
                                        <svg class="w-7 h-7 mb-1 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        <span class="text-[10px] font-semibold text-slate-400">Dokumentasi PUK</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Uraian Artikel -->
                            <div class="p-4 space-y-1.5">
                                <span class="text-[10px] font-bold text-blue-700 block">
                                    {{ \Carbon\Carbon::parse($art->tanggal_kegiatan)->translatedFormat('d F Y') }}
                                </span>
                                <h3 class="text-xs font-extrabold text-slate-800 leading-snug line-clamp-2">
                                    {{ $art->judul }}
                                </h3>
                                <p class="text-[11px] text-slate-500 leading-relaxed line-clamp-3">
                                    {{ $art->deskripsi }}
                                </p>
                            </div>
                        </div>

                        <!-- Footer Link Detail -->
                        <div class="p-4 pt-0 mt-2 flex items-center justify-between border-t border-slate-50 pt-2.5">
                            <span class="text-[10px] text-slate-400 truncate max-w-[110px]">
                                📍 {{ $art->lokasi }}
                            </span>
                            <a href="{{ route('portal.activity.show', $art->id) }}" class="text-[11px] font-bold text-blue-700 hover:text-blue-800 hover:underline shrink-0">
                                Baca Selengkapnya →
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 glass-box p-6 rounded-2xl text-center text-xs text-slate-400 bg-white">
                        Belum ada artikel warta kegiatan yang dipublikasikan.
                    </div>
                @endforelse
            </div>
        </section>

    </div>
</div>
@endsection