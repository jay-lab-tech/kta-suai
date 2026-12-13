@extends('portal.layout')
@section('title', 'Struktur Organisasi PUK')

@section('portal-content')
<div class="glass-box rounded-3xl p-6 sm:p-8">
    <div class="mb-6">
        <h2 class="text-lg font-extrabold text-slate-800">Jajaran Pengurus PUK SP TSK-SPSI</h2>
        <p class="text-xs text-slate-500">PT. Subang Autocomp Indonesia Periode Berjalan</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
        @forelse($organizations as $org)
            <div class="bg-white/60 border border-white/80 p-4 rounded-2xl flex flex-col items-center text-center shadow-xs">
                <img src="{{ $org->foto ? asset('storage/' . $org->foto) : 'https://ui-avatars.com/api/?name='.urlencode($org->nama).'&background=dbeafe&color=1e40af' }}" class="w-20 h-20 object-cover rounded-2xl border-2 border-white shadow-sm mb-3">
                <span class="text-[10px] font-bold text-blue-700 bg-blue-50 px-2.5 py-1 rounded-lg mb-1 uppercase tracking-wide">{{ $org->jabatan }}</span>
                <h3 class="font-extrabold text-slate-800 text-sm">{{ $org->nama }}</h3>
                <span class="text-[11px] text-slate-400">NIK: {{ $org->nik ?? '-' }}</span>
            </div>
        @empty
            <div class="col-span-3 text-center py-8 text-slate-400 text-xs">Belum ada daftar pengurus.</div>
        @endforelse
    </div>
</div>
@endsection