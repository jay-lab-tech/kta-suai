@extends('layouts.app')
@section('title', 'Struktur Organisasi PUK')

@section('content')
<div class="w-full space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Struktur Pengurus PUK</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola jajaran kepengurusan SP TSK-SPSI PT SUAI</p>
        </div>
    </div>

    @if(session('success'))
        <div class="glass-card p-4 rounded-2xl border-l-4 border-l-blue-600 text-blue-900 text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="glass-card p-4 rounded-2xl border-l-4 border-l-rose-500 text-rose-700 text-xs font-semibold">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Tambah Pengurus -->
        <div class="glass-card p-6 rounded-3xl h-fit">
            <h2 class="text-sm font-bold text-slate-800 mb-4">Tambah Pengurus</h2>
            <form action="{{ route('admin.organization.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Jabatan</label>
                    <input type="text" name="jabatan" placeholder="Contoh: Ketua PUK / Sekretaris" required class="w-full px-3.5 py-2.5 bg-white/70 border border-slate-200/80 rounded-2xl text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" required class="w-full px-3.5 py-2.5 bg-white/70 border border-slate-200/80 rounded-2xl text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">NIK (Opsional)</label>
                    <input type="text" name="nik" placeholder="Nomor Induk Karyawan" class="w-full px-3.5 py-2.5 bg-white/70 border border-slate-200/80 rounded-2xl text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Urutan Tampil (Hirarki)</label>
                    <input type="number" name="urutan" value="1" min="1" required class="w-full px-3.5 py-2.5 bg-white/70 border border-slate-200/80 rounded-2xl text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                    <span class="text-[10px] text-slate-400">1: Ketua, 2: Wakil, 3: Sekretaris, dst.</span>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Foto Pengurus</label>
                    <input type="file" name="foto" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition">
                </div>
                <button type="submit" class="w-full bg-gradient-to-r from-blue-700 to-blue-500 hover:from-blue-800 hover:to-blue-600 text-white font-bold py-2.5 rounded-2xl text-xs shadow-md shadow-blue-700/20 transition">
                    Simpan Pengurus
                </button>
            </form>
        </div>

        <!-- Daftar Pengurus -->
<div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4 h-fit">
    @forelse($organizations as $org)
        <div class="glass-card p-4 sm:p-5 rounded-3xl flex items-center justify-between gap-3 border border-white/60 shadow-xs hover:shadow-md transition">
            <!-- Sisi Kiri: Foto/Avatar & Informasi Pengurus -->
            <div class="flex items-center gap-3.5 min-w-0 flex-1">
                @if($org->foto)
                    <img src="{{ asset('storage/' . $org->foto) }}" class="w-14 h-14 object-cover rounded-2xl border border-white shadow-xs shrink-0">
                @else
                    <div class="w-14 h-14 rounded-2xl bg-blue-100/80 border border-blue-200/50 flex items-center justify-center text-blue-700 font-extrabold text-base shrink-0">
                        {{ strtoupper(substr($org->nama, 0, 2)) }}
                    </div>
                @endif
                <div class="min-w-0 flex-1 pr-1">
                    <span class="inline-block max-w-full truncate text-[10px] font-extrabold text-blue-700 uppercase tracking-wider bg-blue-50 border border-blue-100 px-2 py-0.5 rounded-lg mb-1">
                        {{ $org->jabatan }}
                    </span>
                    <h3 class="font-extrabold text-slate-800 text-sm truncate leading-tight">{{ $org->nama }}</h3>
                    <p class="text-[11px] text-slate-400 mt-0.5 truncate">NIK: {{ $org->nik ?? '-' }}</p>
                </div>
            </div>

            <!-- Sisi Kanan: Tombol Aksi (Edit & Hapus) yang Terkunci di Pojok Kanan -->
            <div class="flex items-center gap-1 shrink-0 self-start sm:self-center pl-2 border-l border-slate-100">
                <!-- Tombol Edit Modal -->
                <button type="button" 
                        onclick="openEditModal({{ $org->id }}, '{{ addslashes($org->jabatan) }}', '{{ addslashes($org->nama) }}', '{{ $org->nik ?? '' }}', {{ $org->urutan }})" 
                        class="p-1.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition" 
                        title="Edit Pengurus">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                </button>

                <!-- Tombol Hapus -->
                <form action="{{ route('admin.organization.destroy', $org->id) }}" method="POST" onsubmit="return confirm('Hapus pengurus ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition" title="Hapus Pengurus">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="col-span-2 glass-card p-10 text-center text-slate-400 rounded-3xl text-xs font-medium">
            Belum ada pengurus yang didaftarkan. Gunakan form di sebelah kiri untuk menambahkan pengurus baru.
        </div>
    @endforelse
</div>
    </div>
</div>

<!-- MODAL POPUP EDIT PENGURUS -->
<div id="editModal" class="fixed inset-0 z-50 hidden bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="glass-card w-full max-w-md p-6 rounded-3xl bg-white shadow-2xl relative">
        <div class="flex items-center justify-between mb-4 border-b border-slate-100 pb-3">
            <h3 class="text-sm font-extrabold text-slate-800">Edit Data Pengurus PUK</h3>
            <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600 p-1 text-base leading-none">
                ✕
            </button>
        </div>

        <form id="editForm" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Jabatan</label>
                <input type="text" id="edit_jabatan" name="jabatan" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Nama Lengkap</label>
                <input type="text" id="edit_nama" name="nama" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">NIK (Opsional)</label>
                <input type="text" id="edit_nik" name="nik" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Urutan Hirarki</label>
                <input type="number" id="edit_urutan" name="urutan" min="1" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Ganti Foto (Biarkan kosong jika tidak diubah)</label>
                <input type="file" name="foto" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-blue-50 file:text-blue-700">
            </div>

            <div class="flex items-center gap-2 pt-2">
                <button type="button" onclick="closeEditModal()" class="w-1/2 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-2xl text-xs font-bold transition">
                    Batal
                </button>
                <button type="submit" class="w-1/2 py-2.5 bg-blue-700 hover:bg-blue-800 text-white rounded-2xl text-xs font-bold shadow-md shadow-blue-700/20 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditModal(id, jabatan, nama, nik, urutan) {
        const form = document.getElementById('editForm');
        form.action = `/admin/organization/${id}`;
        
        document.getElementById('edit_jabatan').value = jabatan;
        document.getElementById('edit_nama').value = nama;
        document.getElementById('edit_nik').value = nik;
        document.getElementById('edit_urutan').value = urutan;
        
        document.getElementById('editModal').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }
</script>
@endsection