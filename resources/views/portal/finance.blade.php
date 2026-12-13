@extends('portal.layout')
@section('title', 'Transparansi Kas Serikat')

@section('portal-content')
<div class="space-y-6">
    <!-- Card Ringkasan Kas -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="glass-box p-5 rounded-3xl">
            <span class="text-[10px] font-bold uppercase text-slate-400">Total Pemasukan</span>
            <div class="text-lg font-extrabold text-emerald-600 mt-1">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</div>
        </div>
        <div class="glass-box p-5 rounded-3xl">
            <span class="text-[10px] font-bold uppercase text-slate-400">Total Pengeluaran</span>
            <div class="text-lg font-extrabold text-rose-600 mt-1">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</div>
        </div>
        <div class="glass-box p-5 rounded-3xl">
            <span class="text-[10px] font-bold uppercase text-slate-400">Saldo Kas Saat Ini</span>
            <div class="text-lg font-extrabold text-blue-700 mt-1">Rp {{ number_format($saldo, 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- Riwayat Transaksi Kas (Read Only) -->
    <div class="glass-box rounded-3xl p-6">
        <h2 class="text-sm font-extrabold text-slate-800 mb-4">Riwayat Arus Kas Serikat</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-white/40 uppercase text-[10px] font-bold text-slate-400 border-b border-white/60">
                    <tr>
                        <th class="py-3 px-3">Tanggal</th>
                        <th class="py-3 px-3">Keterangan</th>
                        <th class="py-3 px-3">Kategori</th>
                        <th class="py-3 px-3 text-right">Nominal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/60">
                    @forelse($finances as $f)
                        <tr>
                            <td class="py-3 px-3">{{ \Carbon\Carbon::parse($f->tanggal)->format('d/m/Y') }}</td>
                            <td class="py-3 px-3 font-semibold text-slate-800">{{ $f->keterangan }}</td>
                            <td class="py-3 px-3"><span class="px-2 py-0.5 rounded bg-slate-100 text-[10px]">{{ $f->kategori }}</span></td>
                            <td class="py-3 px-3 text-right font-bold {{ $f->tipe == 'masuk' ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $f->tipe == 'masuk' ? '+' : '-' }} Rp {{ number_format($f->nominal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-6 text-center text-slate-400">Belum ada riwayat transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection