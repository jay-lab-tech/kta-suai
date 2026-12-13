<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Organization;
use App\Models\Finance;
use App\Models\Activity;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
class UserPortalController extends Controller
{
    private function getLoggedInMember()
    {
        // Mendukung kedua format session agar aman
        $member = session('member');
        if ($member) {
            return is_object($member) ? $member : Member::find($member);
        }

        $memberId = session('member_id');
        if (!$memberId) {
            return null;
        }
        return Member::find($memberId);
    }

    // Tab 0: Dashboard Portal Karyawan
    public function dashboard()
    {
        $member = $this->getLoggedInMember();
        if (!$member) {
            return redirect()->route('login')->withErrors(['nik' => 'Silakan masuk menggunakan NIK dan tanggal lahir terlebih dahulu.']);
        }

        // Ambil agenda aktif yang akan datang
        $upcomingAgendas = Activity::where('tipe', 'agenda')
            ->whereDate('tanggal_kegiatan', '>=', now()->toDateString())
            ->orderBy('tanggal_kegiatan', 'asc')
            ->take(3)
            ->get();

        // Ambil warta/artikel terbaru
        $latestArticles = Activity::where('tipe', 'artikel')
            ->orderBy('tanggal_kegiatan', 'desc')
            ->take(2)
            ->get();

        // Data kas sederhana untuk ringkasan
        $totalKasMasuk = Finance::where('tipe', 'masuk')->sum('nominal');
        $totalKasKeluar = Finance::where('tipe', 'keluar')->sum('nominal');
        $saldoKas = $totalKasMasuk - $totalKasKeluar;

        return view('portal.dashboard', compact('member', 'upcomingAgendas', 'latestArticles', 'saldoKas'));
    }

    // Tab 1: KTA Digital
    public function myCard()
    {
        $member = $this->getLoggedInMember();
        if (!$member) return redirect()->route('login');
        return view('portal.card', compact('member'));
    }
    public function exportPdfCard()
{
    $member = $this->getLoggedInMember();
    if (!$member) return redirect()->route('login');

    // Load view khusus PDF, lalu unduh dengan nama file KTA
    $pdf = Pdf::loadView('portal.card_pdf', compact('member'));
    $pdf->setPaper('A4', 'portrait'); // Atau sesuaikan ukuran kertas

    return $pdf->download('KTA-Digital-' . $member->nomor_kta . '.pdf');
}

    // Tab 2: Struktur Organisasi (Read-only)
    public function organization()
    {
        $member = $this->getLoggedInMember();
        if (!$member) return redirect()->route('login');
        $organizations = Organization::orderBy('urutan', 'asc')->get();
        return view('portal.organization', compact('member', 'organizations'));
    }

    // Tab 3: Laporan Keuangan (Read-only)
    public function finance()
    {
        $member = $this->getLoggedInMember();
        if (!$member) return redirect()->route('login');
        
        $finances = Finance::orderBy('tanggal', 'desc')->take(20)->get();
        $totalMasuk = Finance::where('tipe', 'masuk')->sum('nominal');
        $totalKeluar = Finance::where('tipe', 'keluar')->sum('nominal');
        $saldo = $totalMasuk - $totalKeluar; // Diperbaiki operator minusnya

        return view('portal.finance', compact('member', 'finances', 'totalMasuk', 'totalKeluar', 'saldo'));
    }

    // Tab 4: Kegiatan PUK (Agenda & Warta)
    public function activity()
    {
        $member = $this->getLoggedInMember();
        if (!$member) return redirect()->route('login');

        // Agenda mendatang: hanya yang tanggalnya hari ini atau ke depan
        $agendas = Activity::where('tipe', 'agenda')
            ->whereDate('tanggal_kegiatan', '>=', now()->toDateString())
            ->orderBy('tanggal_kegiatan', 'asc')
            ->get();

        // Artikel berita dokumentasi yang sudah terbit
        $artikels = Activity::where('tipe', 'artikel')
            ->orderBy('tanggal_kegiatan', 'desc')
            ->get();

        return view('portal.activity', compact('member', 'agendas', 'artikels'));
    }

    // Detail Artikel / Warta PUK
    public function showArticle($id)
    {
        $member = $this->getLoggedInMember();
        if (!$member) return redirect()->route('login');

        $article = Activity::where('tipe', 'artikel')->findOrFail($id);

        $otherArticles = Activity::where('tipe', 'artikel')
            ->where('id', '!=', $id)
            ->latest('tanggal_kegiatan')
            ->take(3)
            ->get();

        return view('portal.article_detail', compact('member', 'article', 'otherArticles'));
    }
}