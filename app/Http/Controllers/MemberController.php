<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Organization; // <-- Tambahkan ini
use App\Models\Finance;      // <-- Tambahkan ini
use App\Models\Activity;

class MemberController extends Controller
{
    public function index(Request $request)
{
    $query = Member::query();

    // Fitur Pencarian (Nama, NIK, atau Nomor KTA)
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('nama', 'like', "%{$search}%")
              ->orWhere('nik', 'like', "%{$search}%")
              ->orWhere('nomor_kta', 'like', "%{$search}%");
        });
    }

    // Fitur Filter (Jenis Kelamin)
    if ($request->filled('gender')) {
        $query->where('jenis_kelamin', $request->gender);
    }

    $members = $query->latest()->get();
    $totalMembers = Member::count();
    $totalLaki = Member::where('jenis_kelamin', 'Laki-laki')->count();
    $totalPerempuan = Member::where('jenis_kelamin', 'Perempuan')->count();

    return view('index', compact('members', 'totalMembers', 'totalLaki', 'totalPerempuan'));
}

    public function create()
    {
        
        // Cari member terakhir untuk mengambil nomor urut
    $lastMember = Member::latest('id')->first();
    $nextNumber = 1;

    if ($lastMember && $lastMember->nomor_kta) {
        // Ambil 7 digit angka paling belakang
        $parts = explode('.', $lastMember->nomor_kta);
        $lastSeq = end($parts);
        if (is_numeric($lastSeq)) {
            $nextNumber = intval($lastSeq) + 1;
        }
    } else {
        // Default awal jika database masih baru
        $nextNumber = 918; // Mulai lanjutan dari contoh 0000917
    }

    $autoKta = '03.07.09.' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

    return view('form', compact('autoKta'));

    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_kta'    => 'required|unique:members,nomor_kta',
            'nik'          => 'required|string',
            'nama'         => 'required|string|max:255',
            'tempat_lahir' => 'required|string',
            'tanggal_lahir'=> 'required|date',
            'jenis_kelamin'=> 'required|in:Laki-laki,Perempuan',
            'agama'        => 'required|string',
            'alamat'       => 'required|string',
            'foto'         => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('members', 'public');
        }

        $member = Member::create([
            'nomor_kta'     => $request->nomor_kta,
            'nik'           => $request->nik,
            'nama'          => $request->nama,
            'tempat_lahir'  => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'agama'         => $request->agama,
            'alamat'        => $request->alamat,
            'unit_kerja'    => 'PT. SUBANG AUTOCOMP INDONESIA',
            'foto'          => $fotoPath,
        ]);

        return redirect()->route('member.card', $member->id);
    }

    public function showCard($id)
    {
        $member = Member::findOrFail($id);
        return view('card', compact('member'));
    }

    // Form Edit
    public function edit($id)
    {
        $member = Member::findOrFail($id);
        return view('edit', compact('member'));
    }

    // Update Data
    public function update(Request $request, $id)
    {
        $member = Member::findOrFail($id);

        $request->validate([
            'nomor_kta'    => 'required|unique:members,nomor_kta,' . $member->id,
            'nik'          => 'required|string',
            'nama'         => 'required|string|max:255',
            'tempat_lahir' => 'required|string',
            'tanggal_lahir'=> 'required|date',
            'jenis_kelamin'=> 'required|in:Laki-laki,Perempuan',
            'agama'        => 'required|string',
            'alamat'       => 'required|string',
            'foto'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'nomor_kta'     => $request->nomor_kta,
            'nik'           => $request->nik,
            'nama'          => $request->nama,
            'tempat_lahir'  => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'agama'         => $request->agama,
            'alamat'        => $request->alamat,
        ];

        if ($request->hasFile('foto')) {
            if ($member->foto && Storage::disk('public')->exists($member->foto)) {
                Storage::disk('public')->delete($member->foto);
            }
            $data['foto'] = $request->file('foto')->store('members', 'public');
        }

        $member->update($data);

        return redirect()->route('member.index')->with('success', 'Data anggota berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $member = Member::findOrFail($id);

        if ($member->foto && Storage::disk('public')->exists($member->foto)) {
            Storage::disk('public')->delete($member->foto);
        }

        $member->delete();

        return redirect()->route('member.index')->with('success', 'Data anggota berhasil dihapus.');
    }

    // Tampilan KTA khusus sesi Anggota (Portal Mandiri)
    // Tampilan KTA khusus sesi Anggota/Pegawai
public function myCard()
{
    $memberId = session('member_id');
    if (!$memberId) {
        return redirect()->route('login');
    }

    $member = Member::findOrFail($memberId);
    return view('member_card', compact('member')); // <-- Menggunakan tampilan baru khusus pegawai
}
public function printBatch(Request $request)
{
    $ids = $request->input('ids');
    if (!$ids || !is_array($ids)) {
        return back()->with('error', 'Pilih minimal satu anggota untuk dicetak.');
    }

    $members = Member::whereIn('id', $ids)->get();
    return view('print_batch', compact('members'));
}
public function dashboard()
{
    $totalMembers = Member::count();
    $totalLaki = Member::where('jenis_kelamin', 'Laki-laki')->count();
    $totalPerempuan = Member::where('jenis_kelamin', 'Perempuan')->count();
    
    $totalPengurus = Organization::count();
    
    $totalMasuk = Finance::where('tipe', 'masuk')->sum('nominal');
    $totalKeluar = Finance::where('tipe', 'keluar')->sum('nominal');
    $saldo = $totalMasuk - $totalKeluar;

    $recentActivities = Activity::orderBy('tanggal_kegiatan', 'desc')->take(3)->get();

    return view('admin.dashboard', compact(
        'totalMembers', 'totalLaki', 'totalPerempuan', 
        'totalPengurus', 'saldo', 'totalMasuk', 'totalKeluar',
        'recentActivities'
    ));
}
}