<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KTA Digital - {{ $member->nama }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #e0f2fe 0%, #dbeafe 45%, #eff6ff 100%);
            min-height: 100vh;
        }
        .glass-box {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.9);
            box-shadow: 0 12px 35px 0 rgba(30, 64, 175, 0.08);
        }

        /* UKURAN PATEN KARTU FISIK */
        .id-card {
            width: 85.6mm;
            height: 54mm;
            position: relative;
            box-sizing: border-box;
            background-size: 100% 100%;
            background-repeat: no-repeat;
            font-family: Arial, Helvetica, sans-serif;
        }

        /* Mode Cetak Bersih */
  
    .id-card {
        width: 85.6mm;
        height: 54mm;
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
</head>
<body class="py-8 px-4 flex flex-col items-center justify-center">

    <div class="w-full max-w-2xl">
        <!-- TOP NAVBAR PORTAL PEGAWAI (NO SIDEBAR) -->
        <div class="no-print glass-box rounded-2xl p-4 mb-6 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-tr from-blue-700 to-blue-500 rounded-xl flex items-center justify-center text-white font-bold shadow-xs">
                    S
                </div>
                <div>
                    <h1 class="text-sm font-bold text-slate-800">Portal Kartu Anggota</h1>
                    <p class="text-[11px] text-slate-500">{{ $member->nama }} (NIK: {{ $member->nik }})</p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <button onclick="window.print()" class="inline-flex items-center gap-1.5 bg-blue-700 hover:bg-blue-800 text-white font-bold px-4 py-2 rounded-xl text-xs transition shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    Cetak / Simpan
                </button>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold px-3 py-2 rounded-xl text-xs border border-rose-200 transition">
                        Keluar
                    </button>
                </form>
            </div>
        </div>

        <!-- PANGGUNG DISPLAY KARTU -->
        <div class="print-stage glass-box rounded-3xl p-6 sm:p-8 flex flex-col items-center gap-8">
            
            <!-- LABEL DEPAN -->
            <div class="no-print self-start flex items-center gap-2 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                Sisi Depan
            </div>

            <!-- SISI DEPAN (KOORDINAT TERKUNCI) -->
            <div class="id-card rounded-2xl shadow-lg border border-white/60 overflow-hidden"
                 style="background-image: url('{{ asset('assets/images/bg-depan.png') }}');">
                <div class="absolute overflow-hidden" 
                     style="right: 3.0mm; top: 27.2mm; width: 20.2mm; height: 21.0mm;">
                    @if($member->foto)
                        <img src="{{ asset('storage/' . $member->foto) }}" 
                             alt="Foto {{ $member->nama }}" 
                             style="width: 100%; height: 100%; object-fit: cover; object-position: 50% 15%;">
                    @endif
                </div>
                <div class="absolute flex items-center justify-center text-black font-semibold text-center"
                     style="right: 3.0mm; bottom: 1.5mm; width: 20.2mm; height: 4.3mm; font-size: 8.5px; letter-spacing: 0.4px;">
                    {{ $member->nik }}
                </div>
            </div>

            <!-- LABEL BELAKANG -->
            <div class="no-print self-start flex items-center gap-2 text-[11px] font-bold text-slate-500 uppercase tracking-wider pt-2">
                <span class="w-2.5 h-2.5 rounded-full bg-sky-500"></span>
                Sisi Belakang
            </div>

            <!-- SISI BELAKANG (KOORDINAT TERKUNCI) -->
            <div class="id-card rounded-2xl shadow-lg border border-white/60 overflow-hidden"
                 style="background-image: url('{{ asset('assets/images/bg-belakang.png') }}');">
                <div class="absolute flex flex-col font-bold text-black" 
                     style="left: 30.5mm; top: 3.5mm; width: 52mm; font-size: 8.5px; line-height: 1.65;">
                    <span>{{ $member->nomor_kta }}</span>
                    <span class="uppercase">{{ $member->nama }}</span>
                    <span>{{ $member->tempat_lahir }}, {{ \Carbon\Carbon::parse($member->tanggal_lahir)->format('d-m-Y') }}</span>
                    <span>{{ $member->jenis_kelamin }}</span>
                    <span>{{ $member->agama }}</span>
                    <span class="leading-tight text-[8px] line-clamp-2 mt-0.5">{{ $member->alamat }}</span>
                </div>
                <div class="absolute font-bold text-black"
                     style="left: 31.5mm; top: 29.8mm; width: 54mm; font-size: 7.5px;">
                    PT. SUBANG AUTOCOMP INDONESIA
                </div>
            </div>

        </div>
    </div>

</body>
</html>