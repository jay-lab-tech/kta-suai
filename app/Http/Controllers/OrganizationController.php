<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrganizationController extends Controller
{
    public function index()
    {
        $organizations = Organization::orderBy('urutan', 'asc')->get();
        return view('admin.organization.index', compact('organizations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jabatan' => 'required|string|max:100',
            'nama'    => 'required|string|max:150',
            'nik'     => 'nullable|string|max:50',
            'urutan'  => 'required|integer',
            'foto'    => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('organization', 'public');
        }

        Organization::create($validated);
        return back()->with('success', 'Pengurus berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $org = Organization::findOrFail($id);
        if ($org->foto && Storage::disk('public')->exists($org->foto)) {
            Storage::disk('public')->delete($org->foto);
        }
        $org->delete();
        return back()->with('success', 'Data pengurus berhasil dihapus!');
    }
    public function edit($id)
{
    $organization = Organization::findOrFail($id);
    return view('admin.organization.edit', compact('organization'));
}

public function update(Request $request, $id)
{
    $org = Organization::findOrFail($id);

    $validated = $request->validate([
        'jabatan' => 'required|string|max:100',
        'nama'    => 'required|string|max:150',
        'nik'     => 'nullable|string|max:50',
        'urutan'  => 'required|integer',
        'foto'    => 'nullable|image|max:2048',
    ]);

    if ($request->hasFile('foto')) {
        if ($org->foto && Storage::disk('public')->exists($org->foto)) {
            Storage::disk('public')->delete($org->foto);
        }
        $validated['foto'] = $request->file('foto')->store('organization', 'public');
    }

    $org->update($validated);
    return redirect()->route('admin.organization.index')->with('success', 'Data pengurus berhasil diperbarui!');
}
}