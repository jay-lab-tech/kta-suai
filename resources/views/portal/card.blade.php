@extends('portal.layout')
@section('title', 'KTA Digital Saya')

@section('portal-content')
<style>
    .kta-card {
        width: 86.5mm;
        height: 55mm;
        position: relative;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        box-sizing: border-box;
        font-family: Arial, Helvetica, sans-serif;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.15);
    }

    @media print {
        body * {
            visibility: hidden;
        }
        #print-area, #print-area * {
            visibility: visible;
        }
        #print-area {
            position: absolute;
            left: 0;
            top: 0;
            display: flex;
            gap: 10mm;
            padding: 0;
            margin: 0;
        }
        .kta-card {
            box-shadow: none !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    }
</style>

<div class="w-full max-w-5xl mx-auto space-y-6">
    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-200/80 pb-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-800 tracking-tight">Kartu Tanda Anggota (KTA) Digital</h1>
            <p class="text-xs text-slate-500 mt-0.5">Identitas resmi anggota PUK SP TSK-SPSI PT Subang Autocomp Indonesia</p>
        </div>
       <a href="{{ route('portal.card.export') }}" class="px-5 py-2.5 bg-gradient-to-r from-blue-700 to-blue-500 hover:from-blue-800 hover:to-blue-600 text-white rounded-xl text-xs font-bold shadow-md shadow-blue-700/20 transition flex items-center gap-2 cursor-pointer">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
    </svg>
    Save PDF
</a>

    </div>

 <!-- Area Kartu KTA (Depan & Belakang) -->
    <div id="print-area" class="flex flex-col lg:flex-row items-center justify-center gap-8 py-6">
        
        <!-- ================= SISI DEPAN ================= -->
        <div class="space-y-2 text-center">
            <span class="text-[11px] font-black text-slate-400 uppercase tracking-widest block">TAMPAK DEPAN</span>
            <div class="kta-card rounded-2xl overflow-hidden bg-white border border-slate-200" style="background-image: url('{{ asset('assets/images/bg-depan.png') }}'); background-size: 100% 100%;">
                
              <!-- Pas Foto Anggota (Tinggi Disesuaikan Agar Tidak Tenggelam) -->
                <div class="absolute overflow-hidden" style="left: 61.3mm; top: 26.5mm; width: 21.6mm; height: 23.5mm;">
                    @if($member->foto)
                        <img src="{{ asset('storage/' . $member->foto) }}" class="w-full h-full object-cover object-top">
                    @else
                        <div class="w-full h-full bg-slate-100 flex items-center justify-center text-[7px] text-slate-400 font-bold">
                            FOTO 2x3
                        </div>
                    @endif
                </div>

                <!-- Nomor NIK (Menyesuaikan Posisi Bawah Foto) -->
                <div class="absolute flex items-center justify-center text-center" style="left: 61.3mm; top: 50.2mm; width: 21.6mm; height: 3.5mm;">
                    <span class="font-extrabold text-black tracking-wider leading-none" style="font-size: 7.5px;">
                        {{ $member->nik }}
                    </span>
                </div>

            </div>
        </div>

        <!-- ================= SISI BELAKANG ================= -->
        <div class="space-y-2 text-center">
            <span class="text-[11px] font-black text-slate-400 uppercase tracking-widest block">TAMPAK BELAKANG</span>
            <div class="kta-card rounded-2xl overflow-hidden bg-white border border-slate-200 uppercase font-bold text-black" style="background-image: url('{{ asset('assets/images/bg-belakang.png') }}'); background-size: 100% 100%;">
                
                <!-- 6 Baris Data Utama (Sejajar Lurus dengan Titik Dua) -->
                <div class="absolute flex flex-col text-left uppercase font-bold text-black" style="left: 33.2mm; top: 4.10mm; width: 55mm; font-size: 8.5px; line-height: 3.68mm;">
                    <span class="truncate">{{ strtoupper($member->nomor_kta) }}</span>
                    <span class="truncate">{{ strtoupper($member->nama) }}</span>
                    <span class="truncate">{{ strtoupper($member->tempat_lahir) }}, {{ \Carbon\Carbon::parse($member->tanggal_lahir)->format('d-m-Y') }}</span>
                    <span>{{ strtoupper($member->jenis_kelamin) }}</span>
                    <span>{{ strtoupper($member->agama) }}</span>
                    <span class="truncate">{{ strtoupper($member->alamat) }}</span>
                </div>

                <!-- Baris PUK SP TSK-SPSI (Diturunkan Pas Sejajar Titik Dua PUK) -->
                <div class="absolute text-left uppercase font-bold text-black" style="left: 33.2mm; top: 30.2mm; width: 50mm; font-size: 8.5px; line-height: 1;">
                    PT. SUBANG AUTOCOMP INDONESIA
                </div>

            </div>
        </div>

    </div>
@endsection