@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <span class="text-xs font-semibold text-blue-700 uppercase tracking-wider"></span>
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Data Anggota KTA</h1>
            <p class="text-xs text-slate-500 mt-0.5">PT. Subang Autocomp Indonesia</p>
        </div>
        <a href="{{ route('member.create') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-700 to-blue-500 hover:from-blue-800 hover:to-blue-600 text-white text-xs font-bold px-4 py-2.5 rounded-2xl shadow-md shadow-blue-700/20 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Anggota
        </a>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="glass-card p-5 rounded-3xl flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase text-slate-400 tracking-wider">Total Anggota</span>
                <div class="text-2xl font-extrabold text-slate-800 mt-1">{{ $totalMembers }}</div>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-blue-500/10 text-blue-700 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
        </div>

        <div class="glass-card p-5 rounded-3xl flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase text-slate-400 tracking-wider">Laki-Laki</span>
                <div class="text-2xl font-extrabold text-slate-800 mt-1">{{ $totalLaki }}</div>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-sky-500/10 text-sky-700 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            </div>
        </div>

        <div class="glass-card p-5 rounded-3xl flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase text-slate-400 tracking-wider">Perempuan</span>
                <div class="text-2xl font-extrabold text-slate-800 mt-1">{{ $totalPerempuan }}</div>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-indigo-500/10 text-indigo-700 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="glass-card mb-6 p-4 rounded-2xl border-l-4 border-l-blue-600 text-blue-900 text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="glass-card mb-6 p-4 rounded-2xl border-l-4 border-l-rose-500 text-rose-700 text-xs font-semibold">
            {{ session('error') }}
        </div>
    @endif

    <!-- Search & Filter Bar -->
    <div class="glass-card p-4 rounded-3xl mb-6">
        <form action="{{ route('member.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <div class="sm:col-span-6 relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Nama, NIK, atau No KTA..." class="w-full pl-10 pr-4 py-2.5 bg-white/70 border border-slate-200/80 rounded-2xl text-xs focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>

            <div class="sm:col-span-3">
                <select name="gender" class="w-full px-3 py-2.5 bg-white/70 border border-slate-200/80 rounded-2xl text-xs focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    <option value="">Semua Gender</option>
                    <option value="Laki-laki" {{ request('gender') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ request('gender') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>

            <div class="sm:col-span-3 flex gap-2">
                <button type="submit" class="flex-1 bg-blue-700 hover:bg-blue-800 text-white font-semibold rounded-2xl text-xs transition py-2.5 shadow-sm">
                    Filter
                </button>
                @if(request('search') || request('gender'))
                    <a href="{{ route('member.index') }}" class="px-4 py-2.5 glass-card hover:bg-white text-slate-600 font-semibold rounded-2xl text-xs transition flex items-center justify-center">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- FORM CETAK MASSAL / BATCH PRINT -->
    <form action="{{ route('member.print_batch') }}" method="POST">
        @csrf

        <!-- Bar Aksi Batch Print -->
        <div class="flex items-center justify-between mb-3 px-2">
            <span class="text-xs text-slate-500 font-medium">Centang anggota untuk dicetak dalam satu lembar A4:</span>
            <button type="submit" class="inline-flex items-center gap-1.5 bg-gradient-to-r from-blue-700 to-blue-600 hover:from-blue-800 hover:to-blue-700 text-white font-bold text-xs px-4 py-2 rounded-xl shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak Terpilih (A4)
            </button>
        </div>

        <!-- Data Table Card -->
        <div class="glass-card rounded-3xl overflow-hidden mb-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-white/40 uppercase text-[10px] font-bold text-slate-400 tracking-wider border-b border-white/60">
                        <tr>
                            <!-- Checkbox Pilih Semua -->
                            <th class="px-4 py-4 w-10 text-center">
                                <input type="checkbox" id="check-all" onclick="toggleSelectAll(this)" class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer">
                            </th>
                            <th class="px-4 py-4">Anggota</th>
                            <th class="px-4 py-4">NIK</th>
                            <th class="px-4 py-4">No KTA</th>
                            <th class="px-4 py-4">TTL</th>
                            <th class="px-4 py-4">Gender</th>
                            <th class="px-4 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/60">
                        @forelse ($members as $item)
                            <tr class="hover:bg-white/40 transition">
                                <!-- Checkbox Tiap Baris -->
                                <td class="px-4 py-3 text-center">
                                    <input type="checkbox" name="ids[]" value="{{ $item->id }}" class="member-checkbox w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer">
                                </td>
                                <td class="px-4 py-3 flex items-center gap-3">
                                    <img src="{{ asset('storage/' . $item->foto) }}" class="w-9 h-11 object-cover rounded-xl border border-white shadow-xs">
                                    <span class="font-bold text-slate-800 uppercase">{{ $item->nama }}</span>
                                </td>
                                <td class="px-4 py-3 font-semibold text-slate-700">{{ $item->nik }}</td>
                                <td class="px-4 py-3 text-slate-500 font-medium">{{ $item->nomor_kta }}</td>
                                <td class="px-4 py-3">{{ $item->tempat_lahir }}, {{ \Carbon\Carbon::parse($item->tanggal_lahir)->format('d/m/Y') }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2.5 py-1 rounded-xl text-[10px] font-bold {{ $item->jenis_kelamin == 'Laki-laki' ? 'bg-sky-500/10 text-sky-700' : 'bg-pink-500/10 text-pink-700' }}">
                                        {{ $item->jenis_kelamin }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center space-x-1 whitespace-nowrap">
                                    <a href="{{ route('member.card', $item->id) }}" class="inline-block bg-blue-500/10 hover:bg-blue-600 text-blue-700 hover:text-white font-bold px-3 py-1.5 rounded-xl transition">
                                        KTA
                                    </a>
                                    <a href="{{ route('member.edit', $item->id) }}" class="inline-block bg-amber-500/10 hover:bg-amber-600 text-amber-700 hover:text-white font-bold px-3 py-1.5 rounded-xl transition">
                                        Edit
                                    </a>
                                    <!-- Tombol Hapus Mandiri (Bukan bagian dari form batch) -->
                                    <button type="button" onclick="deleteMember('{{ $item->id }}')" class="bg-rose-500/10 hover:bg-rose-600 text-rose-700 hover:text-white font-bold px-3 py-1.5 rounded-xl transition">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-10 text-center text-slate-400 font-medium">
                                    Belum ada data anggota yang tersimpan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </form>

    <!-- Hidden Form untuk Eksekusi Hapus Data -->
    <form id="delete-form" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    <script>
        // Fitur Checklist Semua
        function toggleSelectAll(master) {
            document.querySelectorAll('.member-checkbox').forEach(cb => cb.checked = master.checked);
        }

        // Fitur Hapus Satuan
        function deleteMember(id) {
            if (confirm('Yakin ingin menghapus data anggota ini?')) {
                const form = document.getElementById('delete-form');
                form.action = `/member/${id}`;
                form.submit();
            }
        }
    </script>
@endsection