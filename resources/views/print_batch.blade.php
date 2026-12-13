@extends('layouts.app')
@section('title', 'Cetak Massal KTA')

@section('content')
<style>
    /* Ukuran Kartu CR-80 */
    .id-card {
    width: 87.0mm !important;
    height: 55.0mm !important;
    position: relative;
    box-sizing: border-box;
    background-size: 100% 100%;
    background-repeat: no-repeat;
    font-family: Arial, Helvetica, sans-serif;
    -webkit-print-color-adjust: exact !important;
    print-color-adjust: exact !important;
}

    /* Pengaturan Cetak Bersih di Kertas A4 */
    @media print {
        @page {
            size: A4 portrait;
            margin: 8mm 6mm;
        }
        #sidebar, #sidebar-overlay, header, .no-print {
            display: none !important;
        }
        body {
            background: white !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        .main-content {
            margin-left: 0 !important;
            padding: 0 !important;
            width: 100% !important;
        }
        .batch-container {
            max-width: 100% !important;
            padding: 0 !important;
            box-shadow: none !important;
            background: none !important;
            border: none !important;
        }
        .card-pair {
            page-break-inside: avoid !important;
            margin-bottom: 3.5mm !important;
            display: flex !important;
            justify-content: center !important;
        }
        .id-card {
            border-radius: 0 !important;
            box-shadow: none !important;
            outline: 0.25mm dashed #94a3b8 !important;
        }
    }
</style>

<div class="w-full space-y-4">
    <!-- Bar Kontrol Atas (Hanya tampil di layar) -->
    <div class="no-print glass-card p-4 sm:p-5 rounded-3xl flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-lg font-extrabold text-slate-800">Pratinjau Cetak Massal KTA</h1>
            <p class="text-xs text-slate-500">Terpilih: <b>{{ count($members) }} anggota</b> (Format A4 - Bersisian Depan & Belakang)</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('member.index') }}" class="px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-50 transition">
                ← Kembali ke Data Anggota
            </a>
            <button onclick="window.print()" class="px-5 py-2 bg-gradient-to-r from-blue-700 to-blue-500 hover:from-blue-800 hover:to-blue-600 text-white rounded-xl text-xs font-bold shadow-md shadow-blue-700/20 transition flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak Lembar A4
            </button>
        </div>
    </div>

    <!-- Area Lembar Cetak -->
    <div class="batch-container glass-card p-6 rounded-3xl flex flex-col items-center">
        @foreach($members as $member)
            <div class="card-pair flex flex-wrap items-center justify-center gap-[4mm] mb-4">
                
                <!-- SISI DEPAN (KIRI) -->
                <div class="id-card rounded-xl shadow-md border border-white/60 overflow-hidden" style="background-image: url('{{ asset('assets/images/bg-depan.png') }}');">
                    <div class="absolute overflow-hidden" style="right: 3.0mm; top: 27.2mm; width: 20.2mm; height: 21.0mm;">
                        @if($member->foto)
                            <img src="{{ asset('storage/' . $member->foto) }}" alt="Foto" style="width: 100%; height: 100%; object-fit: cover; object-position: 50% 15%;">
                        @endif
                    </div>
                    <div class="absolute flex items-center justify-center text-black font-semibold text-center" style="right: 3.0mm; bottom: 1.5mm; width: 20.2mm; height: 4.3mm; font-size: 8.5px; letter-spacing: 0.4px;">
                        {{ $member->nik }}
                    </div>
                </div>

                <!-- SISI BELAKANG KARTU -->
<div class="id-card rounded-2xl shadow-md border border-white/60 overflow-hidden uppercase font-bold text-black" style="background-image: url('{{ asset('assets/images/bg-belakang.png') }}');">
    <div class="absolute flex flex-col uppercase font-bold text-black" style="left: 31.0mm; top: 3.5mm; width: 52mm; font-size: 8.5px; line-height: 1.65;">
        <span>{{ strtoupper($member->nomor_kta) }}</span>
        <span>{{ strtoupper($member->nama) }}</span>
        <span>{{ strtoupper($member->tempat_lahir) }}, {{ \Carbon\Carbon::parse($member->tanggal_lahir)->format('d-m-Y') }}</span>
        <span>{{ strtoupper($member->jenis_kelamin) }}</span>
        <span>{{ strtoupper($member->agama) }}</span>
        <span class="leading-tight text-[8px] line-clamp-2 mt-0.5">{{ strtoupper($member->alamat) }}</span>
    </div>
    <div class="absolute font-bold text-black uppercase" style="left: 32.0mm; top: 30.5mm; width: 54mm; font-size: 7.5px;">
        PT. SUBANG AUTOCOMP INDONESIA
    </div>
</div>

            </div>
        @endforeach
    </div>
</div>
@endsection