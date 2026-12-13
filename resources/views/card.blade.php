@extends('layouts.app')
@section('title', 'KTA - ' . $member->nama)

@section('content')
<style>
    /* Standar Ukuran ID Card Fisik CR-80 */
    .id-card {
    width: 86.5mm !important;
    height: 55.0mm !important;
    position: relative;
    box-sizing: border-box;
    background-size: 100% 100%;
    background-repeat: no-repeat;
    font-family: Arial, Helvetica, sans-serif;
    -webkit-print-color-adjust: exact !important;
    print-color-adjust: exact !important;
}

    /* Mode Cetak Bersih */
   /* Mode Cetak Bersih */
    <style>
    .id-card {
        width: 86.5mm !important;
        height: 55.0mm !important;
        position: relative;
        box-sizing: border-box;
        background-size: 100% 100%;
        background-repeat: no-repeat;
        font-family: Arial, Helvetica, sans-serif;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    @media print {
        @page {
            size: A4 portrait;
            margin: 10mm;
        }
        #sidebar, #sidebar-overlay, header, .no-print {
            display: none !important;
        }
        body {
            background: none !important;
            padding: 0 !important;
            margin: 0 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .main-content {
            margin-left: 0 !important;
            padding: 0 !important;
            width: 100% !important;
        }
        /* Tata letak bersebelahan kiri & kanan */
        .print-stage {
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: wrap !important;
            justify-content: center !important;
            align-items: center !important;
            gap: 4mm !important;
            background: none !important;
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
        }
        .id-card {
            box-shadow: none !important;
            border-radius: 0 !important;
            outline: 0.25mm dashed #94a3b8 !important;
            outline-offset: 0 !important;
            page-break-after: avoid !important;
            page-break-inside: avoid !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    }

</style>

<!-- Container Full Width tanpa pembatas max-w -->
<div class="w-full">

    <!-- Topbar Judul & Tombol Aksi -->
    <div class="no-print flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Kartu Tanda Anggota</h1>
            <p class="text-xs text-slate-500 mt-0.5">{{ $member->nama }} (NIK: {{ $member->nik }})</p>
        </div>

        <div class="flex items-center gap-2.5">
            @if(Auth::check())
                <a href="{{ route('member.edit', $member->id) }}" 
                   class="inline-flex items-center gap-2 bg-white/80 hover:bg-white text-slate-700 font-semibold px-4 py-2.5 rounded-2xl text-xs border border-slate-200/80 transition duration-200 active:scale-95 shadow-xs">
                    <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Edit
                </a>
            @endif

            <button onclick="window.print()" 
                    class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-700 to-blue-500 hover:from-blue-800 hover:to-blue-600 text-white font-bold px-5 py-2.5 rounded-2xl text-xs shadow-md shadow-blue-700/20 transition duration-200 active:scale-95">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                Cetak Kartu
            </button>
        </div>
    </div>

    <!-- Panggung Display Kartu Membentang Penuh -->
    <div class="print-stage glass-card rounded-3xl p-6 sm:p-10 flex flex-col items-center gap-8 w-full">
        
        <!-- Label Sisi Depan -->
        <div class="no-print flex items-center gap-2 text-[11px] font-bold text-slate-500 uppercase tracking-wider self-start">
            <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
            Sisi Depan (Front)
        </div>

        <!-- ==================== SISI DEPAN (KOORDINAT TERKUNCI) ==================== -->
        <div class="id-card rounded-2xl shadow-xl border border-white/60 overflow-hidden"
             style="background-image: url('{{ asset('assets/images/bg-depan.png') }}');">
            
            <!-- Pasfoto 2x3 -->
            <div class="absolute overflow-hidden" 
                 style="right: 3.0mm; top: 27.2mm; width: 20.2mm; height: 21.0mm;">
                @if($member->foto)
                    <img src="{{ asset('storage/' . $member->foto) }}" 
                         alt="Foto {{ $member->nama }}" 
                         style="width: 100%; height: 100%; object-fit: cover; object-position: 50% 15%;">
                @endif
            </div>

            <!-- Teks NIK -->
            <div class="absolute flex items-center justify-center text-black font-semibold text-center"
                 style="right: 3.0mm; bottom: 1.5mm; width: 20.2mm; height: 4.3mm; font-size: 8.5px; letter-spacing: 0.4px;">
                {{ $member->nik }}
            </div>
        </div>

        <!-- Label Sisi Belakang -->
        <div class="no-print flex items-center gap-2 text-[11px] font-bold text-slate-500 uppercase tracking-wider self-start pt-2">
            <span class="w-2.5 h-2.5 rounded-full bg-sky-500"></span>
            Sisi Belakang (Back)
        </div>

        <!-- ==================== SISI BELAKANG (KOORDINAT TERKUNCI) ==================== -->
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

</div>
@endsection