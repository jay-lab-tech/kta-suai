@extends('layouts.app')
@section('title', 'Laporan Keuangan')

@section('content')
<div class="w-full space-y-6">
    <!-- Header Modul -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Laporan Kas Serikat</h1>
            <p class="text-xs text-slate-500 mt-0.5">Transparansi arus kas masuk dan keluar PUK SP TSK-SPSI PT SUAI</p>
        </div>
    </div>

    @if(session('success'))
        <div class="glass-card p-4 rounded-2xl border-l-4 border-l-emerald-500 text-emerald-900 text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <!-- Kartu Ringkasan Saldo -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="glass-card p-5 rounded-3xl">
            <span class="text-[10px] font-bold uppercase text-slate-400 tracking-wider">Total Pemasukan</span>
            <div class="text-xl sm:text-2xl font-extrabold text-emerald-600 mt-1">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</div>
            <span class="text-[10px] text-slate-400">Total iuran & kas masuk</span>
        </div>
        <div class="glass-card p-5 rounded-3xl">
            <span class="text-[10px] font-bold uppercase text-slate-400 tracking-wider">Total Pengeluaran</span>
            <div class="text-xl sm:text-2xl font-extrabold text-rose-600 mt-1">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</div>
            <span class="text-[10px] text-slate-400">Total operasional & bantuan</span>
        </div>
        <div class="glass-card p-5 rounded-3xl">
            <span class="text-[10px] font-bold uppercase text-slate-400 tracking-wider">Saldo Kas Saat Ini</span>
            <div class="text-xl sm:text-2xl font-extrabold text-blue-700 mt-1">Rp {{ number_format($saldo, 0, ',', '.') }}</div>
            <span class="text-[10px] text-slate-400">Sisa saldo aktif organisasi</span>
        </div>
    </div>

    <!-- Grid Konten: Form Input (1 Kolom) & Tabel Data Transaksi (2 Kolom) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- SISI KIRI: Form Catat Transaksi Baru (lg:col-span-4) -->
        <div class="lg:col-span-4 glass-card p-5 sm:p-6 rounded-3xl h-fit">
            <h2 class="text-sm font-bold text-slate-800 mb-4 flex items-center gap-2">
                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Catat Arus Kas
            </h2>
            <form action="{{ route('admin.finance.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full px-3.5 py-2.5 bg-white/70 border border-slate-200/80 rounded-2xl text-xs focus:ring-2 focus:ring-blue-500 outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Jenis Transaksi</label>
                    <select name="tipe" required class="w-full px-3.5 py-2.5 bg-white/70 border border-slate-200/80 rounded-2xl text-xs focus:ring-2 focus:ring-blue-500 outline-none transition">
                        <option value="masuk">Pemasukan (Kas Masuk)</option>
                        <option value="keluar">Pengeluaran (Kas Keluar)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Kategori</label>
                    <input type="text" name="kategori" placeholder="Contoh: Iuran Anggota / Operasional" required class="w-full px-3.5 py-2.5 bg-white/70 border border-slate-200/80 rounded-2xl text-xs focus:ring-2 focus:ring-blue-500 outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Nominal (Rp)</label>
                    <input type="number" name="nominal" placeholder="0" min="0" required class="w-full px-3.5 py-2.5 bg-white/70 border border-slate-200/80 rounded-2xl text-xs focus:ring-2 focus:ring-blue-500 outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Keterangan</label>
                    <textarea name="keterangan" rows="3" placeholder="Uraian peruntukan kas..." required class="w-full px-3.5 py-2.5 bg-white/70 border border-slate-200/80 rounded-2xl text-xs focus:ring-2 focus:ring-blue-500 outline-none transition"></textarea>
                </div>
                <button type="submit" class="w-full bg-gradient-to-r from-blue-700 to-blue-500 hover:from-blue-800 hover:to-blue-600 text-white font-bold py-2.5 rounded-2xl text-xs shadow-md shadow-blue-700/20 transition">
                    Simpan Transaksi
                </button>
            </form>
        </div>

        <!-- SISI KANAN: Filter Cetak Periode + Tabel Transaksi (lg:col-span-8) -->
        <div class="lg:col-span-8 space-y-4">
            
            <form action="{{ route('admin.finance.print') }}" method="GET" target="_blank" class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs w-full">
    <span class="font-bold text-slate-700 whitespace-nowrap">Periode Laporan:</span>
    <div class="flex flex-wrap items-center gap-2">
        <input type="date" name="start_date" id="start_date" class="px-3 py-2 bg-white/80 border border-slate-200 rounded-xl outline-none text-xs focus:ring-2 focus:ring-blue-500" required>
        <span class="text-slate-400 font-semibold">s/d</span>
        <input type="date" name="end_date" id="end_date" class="px-3 py-2 bg-white/80 border border-slate-200 rounded-xl outline-none text-xs focus:ring-2 focus:ring-blue-500" required>
        
        <!-- Tombol Pratinjau Cetak / Print Browser -->
        <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white font-bold px-3.5 py-2 rounded-xl transition flex items-center gap-1.5 whitespace-nowrap">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            Print
        </button>

        <!-- Tombol Unduh PDF Asli -->
        <button type="button" onclick="downloadPdf()" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-3.5 py-2 rounded-xl transition flex items-center gap-1.5 whitespace-nowrap">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
            Export PDF
        </button>
    </div>
</form>

<script>
    function downloadPdf() {
        const start = document.getElementById('start_date').value;
        const end = document.getElementById('end_date').value;
        if (!start || !end) {
            alert('Silakan pilih rentang tanggal awal dan akhir terlebih dahulu!');
            return;
        }
        window.location.href = `{{ route('admin.finance.export_pdf') }}?start_date=${start}&end_date=${end}`;
    }
</script>
            

            <!-- Tabel Data Riwayat Transaksi -->
            <div class="glass-card rounded-3xl overflow-hidden p-2">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-white/40 uppercase text-[10px] font-bold text-slate-400 tracking-wider border-b border-white/60">
                            <tr>
                                <th class="px-4 py-3.5">Tanggal</th>
                                <th class="px-4 py-3.5">Keterangan</th>
                                <th class="px-4 py-3.5">Kategori</th>
                                <th class="px-4 py-3.5 text-right">Nominal</th>
                                <th class="px-4 py-3.5 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/60">
                            @forelse($finances as $f)
                                <tr class="hover:bg-white/40 transition">
                                    <td class="px-4 py-3 font-medium whitespace-nowrap text-slate-700">{{ \Carbon\Carbon::parse($f->tanggal)->format('d/m/Y') }}</td>
                                    <td class="px-4 py-3 font-semibold text-slate-800">{{ $f->keterangan }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded-lg bg-blue-50 text-blue-700 border border-blue-100 text-[10px] font-bold">
                                            {{ $f->kategori }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right font-extrabold whitespace-nowrap {{ $f->tipe == 'masuk' ? 'text-emerald-600' : 'text-rose-600' }}">
                                        {{ $f->tipe == 'masuk' ? '+' : '-' }} Rp {{ number_format($f->nominal, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-center whitespace-nowrap">
                                        <form action="{{ route('admin.finance.destroy', $f->id) }}" method="POST" onsubmit="return confirm('Hapus catatan transaksi ini?')">
                                            @csrf 
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-slate-300 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-10 text-center text-slate-400 font-medium">
                                        Belum ada catatan transaksi keuangan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($finances->hasPages())
                    <div class="p-3 border-t border-white/60">
                        {{ $finances->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>
@endsection