<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Arus Kas Serikat PUK SP TSK-SPSI</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; margin: 20mm; color: #111; font-size: 12pt; background: #fff; }
        .kop { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 16px; }
        .kop h2 { margin: 0; font-size: 14pt; text-transform: uppercase; }
        .kop h3 { margin: 2px 0; font-size: 12pt; }
        .kop p { margin: 0; font-size: 10pt; font-style: italic; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 10pt; }
        th, td { border: 1px solid #333; padding: 6px 8px; }
        th { background-color: #f1f5f9; text-transform: uppercase; font-size: 9pt; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        
        @media print {
            .no-print, button {
                display: none !important;
            }
            body {
                margin: 0mm;
            }
        }
    </style>
</head>
<body>

    <!-- Tombol Navigasi (Otomatis Hilang Saat Diprint) -->
    <div class="no-print max-w-4xl mx-auto my-4 flex items-center justify-between" style="display: flex; justify-content: space-between; margin-bottom: 20px;">
        <a href="{{ route('admin.finance.index') }}" style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 10px; color: #334155; text-decoration: none; font-size: 11pt; font-weight: bold;">
             Kembali ke Pengelolaan Kas
        </a>
        
        <button onclick="window.print()" style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px; background: #2563eb; border: none; border-radius: 10px; color: #fff; font-size: 11pt; font-weight: bold; cursor: pointer;">
            Print Sekarang
        </button>
    </div>

    <!-- KOP SURAT ORGANISASI -->
    <div class="kop">
        <h2>Pimpinan Unit Kerja Serikat Pekerja TSK-SPSI</h2>
        <h3>PT. SUBANG AUTOCOMP INDONESIA</h3>
        <p>Jl. Raya Subang Km.22 RT/RW 09/03, Wantilan, Cipendeuy, Kabupaten Subang, Jawa Barat 41271</p>
    </div>

    <div style="text-align: center; margin-bottom: 15px;">
        <h4 style="margin: 0; text-transform: uppercase; text-decoration: underline;">LAPORAN KAS MASUK & KELUAR ORGANISASI</h4>
        @if(isset($startDate) && isset($endDate) && $startDate && $endDate)
            <small>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</small>
        @else
            <small>Periode: Keseluruhan Transaksi</small>
        @endif
    </div>

    <!-- TABEL TRANSAKSI -->
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Tanggal</th>
                <th>Keterangan / Uraian</th>
                <th width="18%">Kategori</th>
                <th width="16%">Masuk (Rp)</th>
                <th width="16%">Keluar (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($finances as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                    <td>{{ $item->keterangan }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td class="text-right">{{ $item->tipe == 'masuk' ? number_format($item->nominal, 0, ',', '.') : '-' }}</td>
                    <td class="text-right">{{ $item->tipe == 'keluar' ? number_format($item->nominal, 0, ',', '.') : '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Tidak ada transaksi pada periode ini.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="font-weight: bold; background: #fafafa;">
                <td colspan="4" class="text-right">TOTAL</td>
                <td class="text-right">Rp {{ number_format($totalMasuk ?? 0, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($totalKeluar ?? 0, 0, ',', '.') }}</td>
            </tr>
            <tr style="font-weight: bold; background: #f1f5f9;">
                <td colspan="4" class="text-right">SALDO AKHIR PERIODE</td>
                <td colspan="2" class="text-center" style="font-size: 11pt;">Rp {{ number_format($saldo ?? 0, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <!-- LEMBAR PENGESAHAN PUK -->
    <div style="margin-top: 40px; display: table; width: 100%;">
        <div style="display: table-cell; width: 50%; text-align: center;">
            Mengetahui,<br><strong>Ketua PUK SP TSK-SPSI</strong><br><br><br><br>
            <u>( ......................................... )</u>
        </div>
        <div style="display: table-cell; width: 50%; text-align: center;">
            Subang, {{ date('d F Y') }}<br><strong>Bendahara</strong><br><br><br><br>
            <u>( ......................................... )</u>
        </div>
    </div>

</body>
</html>