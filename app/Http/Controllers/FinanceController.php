<?php

namespace App\Http\Controllers;

use App\Models\Finance;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class FinanceController extends Controller
{
    public function index()
    {
        $finances = Finance::orderBy('tanggal', 'desc')->paginate(15);
        $totalMasuk = Finance::where('tipe', 'masuk')->sum('nominal');
        $totalKeluar = Finance::where('tipe', 'keluar')->sum('nominal');
        $saldo = $totalMasuk - $totalKeluar;

        return view('admin.finance.index', compact('finances', 'totalMasuk', 'totalKeluar', 'saldo'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal'    => 'required|date',
            'keterangan' => 'required|string|max:255',
            'tipe'       => 'required|in:masuk,keluar',
            'nominal'    => 'required|numeric|min:0',
            'kategori'   => 'required|string|max:100',
        ]);

        Finance::create($validated);
        return back()->with('success', 'Transaksi keuangan berhasil dicatat!');
    }

    public function destroy($id)
    {
        Finance::findOrFail($id)->delete();
        return back()->with('success', 'Catatan keuangan berhasil dihapus!');
    }
    public function printReport(Request $request)
{
    $query = Finance::query();

    if ($request->filled('start_date') && $request->filled('end_date')) {
        $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
    }

    $finances = $query->orderBy('tanggal', 'asc')->get();
    
    $totalMasuk = $finances->where('tipe', 'masuk')->sum('nominal');
    $totalKeluar = $finances->where('tipe', 'keluar')->sum('nominal');
    $saldo = $totalMasuk - $totalKeluar;

    $startDate = $request->start_date;
    $endDate = $request->end_date;

    return view('admin.finance.print_report', compact('finances', 'totalMasuk', 'totalKeluar', 'saldo', 'startDate', 'endDate'));
}
public function exportPdf(Request $request)
{
    $query = Finance::query();

    if ($request->filled('start_date') && $request->filled('end_date')) {
        $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
    }

    $finances = $query->orderBy('tanggal', 'asc')->get();
    
    $totalMasuk = $finances->where('tipe', 'masuk')->sum('nominal');
    $totalKeluar = $finances->where('tipe', 'keluar')->sum('nominal');
    $saldo = $totalMasuk - $totalKeluar;

    $startDate = $request->start_date;
    $endDate = $request->end_date;

    // Load view cetak yang sudah kita buat sebelumnya
    $pdf = Pdf::loadView('admin.finance.print_report', compact(
        'finances', 'totalMasuk', 'totalKeluar', 'saldo', 'startDate', 'endDate'
    ))->setPaper('a4', 'portrait');

    return $pdf->download('Laporan-Kas-PUK-SUAI-'.date('YmdHis').'.pdf');
}
}