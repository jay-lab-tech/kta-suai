@extends('portal.layout')
@section('title', $article->judul)

@section('portal-content')
<div class="w-full max-w-4xl mx-auto space-y-6">
    <!-- Tombol Kembali -->
    <div>
        <a href="{{ route('portal.activity') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-blue-700 bg-white/70 border border-slate-200 px-3.5 py-2 rounded-xl transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Daftar Kegiatan
        </a>
    </div>

    <!-- Konten Artikel -->
    <article class="glass-box rounded-3xl overflow-hidden p-6 sm:p-8 space-y-6">
        <!-- Header Info -->
        <div class="space-y-3">
            <div class="flex flex-wrap items-center gap-3 text-xs">
                <span class="bg-blue-50 text-blue-700 border border-blue-200 font-extrabold px-3 py-1 rounded-lg">
                    Warta PUK
                </span>
                <span class="text-slate-400 font-medium">
                    📅 {{ \Carbon\Carbon::parse($article->tanggal_kegiatan)->translatedFormat('d F Y') }}
                </span>
                <span class="text-slate-400 font-medium">
                    📍 {{ $article->lokasi }}
                </span>
            </div>
            <h1 class="text-xl sm:text-3xl font-extrabold text-slate-800 leading-tight">
                {{ $article->judul }}
            </h1>
        </div>

        <!-- Foto Utama -->
        @if($article->foto)
            <div class="w-full rounded-2xl overflow-hidden shadow-sm border border-slate-100">
                <img src="{{ asset('storage/' . $article->foto) }}" alt="{{ $article->judul }}" class="w-full max-h-[420px] object-cover">
            </div>
        @endif

        <!-- Isi Teks Artikel -->
        <div class="text-slate-700 text-sm sm:text-base leading-relaxed whitespace-pre-line space-y-4 font-normal">
            {{ $article->deskripsi }}
        </div>
    </article>

    <!-- Artikel Warta Lainnya -->
    @if($otherArticles->count() > 0)
        <div class="space-y-4 pt-4">
            <h2 class="text-sm font-extrabold text-slate-800 uppercase tracking-wide">Warta Kegiatan Lainnya</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach($otherArticles as $item)
                    <a href="{{ route('portal.activity.show', $item->id) }}" class="glass-box p-4 rounded-2xl block group hover:shadow-md transition">
                        <span class="text-[10px] font-bold text-blue-700 block">{{ \Carbon\Carbon::parse($item->tanggal_kegiatan)->format('d M Y') }}</span>
                        <h3 class="text-xs font-bold text-slate-800 mt-1 line-clamp-2 group-hover:text-blue-700 transition">{{ $item->judul }}</h3>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection