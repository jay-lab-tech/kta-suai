<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;
use Illuminate\Support\Facades\Storage;

class ActivityController extends Controller
{
    public function index()
{
    $today = now()->toDateString();

    // 1. Agenda yang belum lewat (aktif)
    $agendas = Activity::where('tipe', 'agenda')
        ->whereDate('tanggal_kegiatan', '>=', $today)
        ->orderBy('tanggal_kegiatan', 'asc')
        ->get();

    // 2. Agenda yang sudah lewat tanggalnya
    $expiredAgendas = Activity::where('tipe', 'agenda')
        ->whereDate('tanggal_kegiatan', '<', $today)
        ->orderBy('tanggal_kegiatan', 'desc')
        ->get();

    // 3. Artikel warta
    $artikels = Activity::where('tipe', 'artikel')
        ->orderBy('tanggal_kegiatan', 'desc')
        ->get();

    return view('admin.activity.index', compact('agendas', 'expiredAgendas', 'artikels'));
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'            => 'required|string|max:200',
            'tipe'             => 'required|in:agenda,artikel',
            'status'           => 'nullable|string',
            'tanggal_kegiatan' => 'required|date',
            'lokasi'           => 'required|string|max:150',
            'deskripsi'        => 'required|string',
            'foto'             => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('activities', 'public');
        }

        if ($request->tipe === 'agenda' && empty($validated['status'])) {
            $validated['status'] = 'Mendatang';
        }

        Activity::create($validated);

        return redirect()->route('admin.activity.index')->with('success', 'Data kegiatan berhasil dipublikasikan!');
    }

    public function destroy($id)
    {
        $activity = Activity::findOrFail($id);
        if ($activity->foto && Storage::disk('public')->exists($activity->foto)) {
            Storage::disk('public')->delete($activity->foto);
        }
        $activity->delete();

        return redirect()->route('admin.activity.index')->with('success', 'Data kegiatan berhasil dihapus!');
    }
    public function update(Request $request, $id)
{
    $activity = Activity::findOrFail($id);

    $validated = $request->validate([
        'judul'            => 'required|string|max:200',
        'tipe'             => 'required|in:agenda,artikel',
        'status'           => 'nullable|string',
        'tanggal_kegiatan' => 'required|date',
        'lokasi'           => 'required|string|max:150',
        'deskripsi'        => 'required|string',
        'foto'             => 'nullable|image|max:2048',
    ]);

    if ($request->hasFile('foto')) {
        // Hapus foto lama jika sebelumnya sudah ada foto tersimpan
        if ($activity->foto && Storage::disk('public')->exists($activity->foto)) {
            Storage::disk('public')->delete($activity->foto);
        }
        $validated['foto'] = $request->file('foto')->store('activities', 'public');
    }

    $activity->update($validated);

    return redirect()->route('admin.activity.index')->with('success', 'Data kegiatan & foto berhasil diperbarui!');
}
}