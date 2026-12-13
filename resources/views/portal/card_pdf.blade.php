<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>KTA Digital - {{ $member->nama }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #ffffff;
            color: #111111;
            text-align: center;
        }
        .header {
            margin-bottom: 25px;
        }
        .header h3 {
            margin: 0;
            font-size: 16pt;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .header p {
            margin: 5px 0 0;
            font-size: 10pt;
            color: #555555;
        }
        .card-container {
            width: 100%;
            margin: 0 auto;
            text-align: center;
        }
        /* Ukuran standar kartu CR-80 dalam milimeter untuk Dompdf */
        .kta-card {
            width: 87.0mm;
            height: 55.0mm;
            position: relative;
            background-size: 100% 100%;
            background-repeat: no-repeat;
            display: inline-block;
            margin: 10px 15px;
            vertical-align: middle;
            border-radius: 8px;
            border: 1px solid #d1d5db;
        }
    </style>
</head>
<body>

    <div class="header">
        <h3>KARTU TANDA ANGGOTA DIGITAL</h3>
        <p>PUK SP TSK-SPSI PT SUBANG AUTOCOMP INDONESIA</p>
    </div>

    <div class="card-container">
        
        <!-- SISI DEPAN KARTU -->
        <div class="kta-card" style="background-image: url('{{ public_path('assets/images/bg-depan.png') }}');">
            <!-- Foto Anggota -->
            @if($member->foto && file_exists(storage_path('app/public/' . $member->foto)))
                <div style="position: absolute; right: 3.0mm; top: 27.2mm; width: 20.2mm; height: 21.0mm; overflow: hidden;">
                    <img src="{{ storage_path('app/public/' . $member->foto) }}" style="width: 100%; height: 100%; object-fit: cover; object-position: 50% 15%;">
                </div>
            @endif
            <!-- NIK Anggota -->
            <div style="position: absolute; text-align: center; right: 3.0mm; bottom: 1.5mm; width: 20.2mm; height: 4.3mm; font-weight: bold; font-size: 8.5px; letter-spacing: 0.4px; color: #000;">
                {{ $member->nik }}
            </div>
        </div>

        <!-- SISI BELAKANG KARTU -->
        <div class="kta-card" style="background-image: url('{{ public_path('assets/images/bg-belakang.png') }}'); text-transform: uppercase; font-weight: bold; color: #000;">
            <!-- Data Identitas Belakang -->
            <div style="position: absolute; text-align: left; left: 31.0mm; top: 3.5mm; width: 52mm; font-size: 8.5px; line-height: 1.65;">
                <div style="white-space: nowrap;">{{ strtoupper($member->nomor_kta) }}</div>
                <div style="white-space: nowrap;">{{ strtoupper($member->nama) }}</div>
                <div style="white-space: nowrap;">{{ strtoupper($member->tempat_lahir) }}, {{ \Carbon\Carbon::parse($member->tanggal_lahir)->format('d-m-Y') }}</div>
                <div>{{ strtoupper($member->jenis_kelamin) }}</div>
                <div>{{ strtoupper($member->agama) }}</div>
                <div style="font-size: 7.5px; line-height: 1.2; margin-top: 2px;">{{ strtoupper($member->alamat) }}</div>
            </div>
            <!-- Perusahaan -->
            <div style="position: absolute; text-align: left; left: 32.0mm; top: 30.5mm; width: 54mm; font-size: 7.5px;">
                PT. SUBANG AUTOCOMP INDONESIA
            </div>
        </div>

    </div>

</body>
</html>