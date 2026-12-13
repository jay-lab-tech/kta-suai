@extends('layouts.app')
@section('title', 'Kelola Kegiatan & Warta PUK')

@section('content')
<div class="w-full space-y-6">
    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Manajemen Kegiatan & Warta</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola agenda mendatang, arsip kegiatan terlaksana, dan publikasi artikel PUK</p>
        </div>
    </div>

    @if(session('success'))
        <div class="glass-card p-4 rounded-2xl border-l-4 border-l-emerald-500 text-emerald-900 text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- KOLOM KIRI: Form Input Publikasi (4 Kolom) -->
        <div class="lg:col-span-4 glass-card p-6 rounded-3xl h-fit shadow-xs">
            <h2 class="text-sm font-extrabold text-slate-800 mb-4">Tambah Publikasi Baru</h2>
            
            <form action="{{ route('admin.activity.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Tipe Publikasi</label>
                    <select name="tipe" id="tipeSelect" required class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-2xl text-xs font-bold text-blue-700 outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="agenda"> Agenda Kegiatan (Mendatang)</option>
                        <option value="artikel"> Warta & Artikel (Dokumentasi)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Judul Kegiatan / Berita</label>
                    <input type="text" name="judul" placeholder="Contoh: Rapat Pleno Serikat..." required class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-2xl text-xs outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Tanggal</label>
                        <input type="date" name="tanggal_kegiatan" value="{{ date('Y-m-d') }}" required class="w-full px-3 py-2 bg-white border border-slate-200 rounded-2xl text-xs outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Status</label>
                        <select name="status" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-2xl text-xs outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="Mendatang">Mendatang</option>
                            <option value="Terlaksana">Terlaksana</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Lokasi</label>
                    <input type="text" name="lokasi" placeholder="Misal: Kantin PT SUAI" required class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-2xl text-xs outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Foto Pamflet / Dokumentasi</label>
                    <input type="file" name="foto" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-blue-50 file:text-blue-700">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Uraian / Isi Narasi</label>
                    <textarea name="deskripsi" rows="4" placeholder="Keterangan agenda atau isi warta artikel..." required class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-2xl text-xs outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-blue-700 to-blue-500 hover:from-blue-800 hover:to-blue-600 text-white font-bold py-2.5 rounded-2xl text-xs shadow-md shadow-blue-700/20 transition cursor-pointer">
                    Publikasikan
                </button>
            </form>
        </div>

        <!-- KOLOM KANAN: Manajemen Tab Data (8 Kolom) -->
        <div class="lg:col-span-8 space-y-4">
            
            <!-- Tab Navigation Bar (Serba Putih Bersih) -->
            <div class="flex items-center gap-1.5 p-1.5 bg-white border border-slate-200/80 rounded-2xl shadow-xs w-fit">
                <button type="button" onclick="switchTab('aktif')" id="tab-aktif-btn" class="px-4 py-2 rounded-xl text-xs font-extrabold transition cursor-pointer bg-blue-50 text-blue-700 border border-blue-200/60 shadow-2xs">
                     Agenda Aktif ({{ count($agendas) }})
                </button>
                <button type="button" onclick="switchTab('selesai')" id="tab-selesai-btn" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-500 hover:text-slate-800 hover:bg-slate-50 transition cursor-pointer">
                     Selesai / Arsip ({{ count($expiredAgendas) }})
                </button>
                <button type="button" onclick="switchTab('artikel')" id="tab-artikel-btn" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-500 hover:text-slate-800 hover:bg-slate-50 transition cursor-pointer">
                     Warta & Artikel ({{ count($artikels) }})
                </button>
            </div>

            <!-- TAB 1: AGENDA AKTIF -->
            <div id="tab-aktif" class="glass-card p-5 rounded-3xl space-y-3">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <span class="text-xs font-bold text-slate-400">Jadwal kegiatan serikat yang belum terlaksana</span>
                </div>
                <div class="space-y-3">
                    @forelse($agendas as $agenda)
                        <div class="p-4 rounded-2xl bg-white border border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-2xs">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] font-bold bg-amber-50 text-amber-700 px-2 py-0.5 rounded-md border border-amber-200">
                                        {{ \Carbon\Carbon::parse($agenda->tanggal_kegiatan)->format('d M Y') }}
                                    </span>
                                    <span class="text-[10px] font-medium text-slate-400">📍 {{ $agenda->lokasi }}</span>
                                </div>
                                <h3 class="text-xs font-extrabold text-slate-800">{{ $agenda->judul }}</h3>
                                <p class="text-[11px] text-slate-500 line-clamp-2">{{ $agenda->deskripsi }}</p>
                            </div>
                            <div class="flex items-center gap-1 self-end sm:self-center shrink-0">
                                <button type="button" onclick="openEditActivityModal({{ $agenda->id }}, '{{ addslashes($agenda->judul) }}', '{{ $agenda->tipe }}', '{{ $agenda->status ?? 'Mendatang' }}', '{{ $agenda->tanggal_kegiatan }}', '{{ addslashes($agenda->lokasi) }}', '{{ addslashes(str_replace(["\r", "\n"], ' ', $agenda->deskripsi)) }}')" class="p-1.5 text-slate-400 hover:text-blue-600 rounded-xl hover:bg-blue-50 transition cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                </button>
                                <form action="{{ route('admin.activity.destroy', $agenda->id) }}" method="POST" onsubmit="return confirm('Hapus agenda ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 rounded-xl hover:bg-rose-50 transition cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-xs text-slate-400 py-6">Tidak ada agenda aktif saat ini.</p>
                    @endforelse
                </div>
            </div>

            <!-- TAB 2: AGENDA SELESAI / ARSIP -->
            <div id="tab-selesai" class="glass-card p-5 rounded-3xl space-y-3 hidden">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <span class="text-xs font-bold text-slate-400">Kegiatan yang sudah melewati tanggal pelaksanaan</span>
                </div>
                <div class="space-y-2.5">
                    @forelse($expiredAgendas as $exp)
                        <div class="p-3.5 rounded-2xl bg-white border border-slate-200/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-2xs">
                            <div class="space-y-1 min-w-0 flex-1">
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] font-bold bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md">
                                        {{ \Carbon\Carbon::parse($exp->tanggal_kegiatan)->format('d M Y') }}
                                    </span>
                                    <span class="text-[10px] font-medium text-slate-400">📍 {{ $exp->lokasi }}</span>
                                </div>
                                <h3 class="text-xs font-bold text-slate-800 truncate">{{ $exp->judul }}</h3>
                                <p class="text-[11px] text-slate-500 line-clamp-1">{{ $exp->deskripsi }}</p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0 self-end sm:self-center">
                                <button type="button" onclick="openConvertToArticleModal({{ $exp->id }}, '{{ addslashes($exp->judul) }}', '{{ $exp->tanggal_kegiatan }}', '{{ addslashes($exp->lokasi) }}', '{{ addslashes(str_replace(["\r", "\n"], ' ', $exp->deskripsi)) }}')" class="px-3 py-1.5 rounded-xl bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white border border-blue-200 hover:border-transparent text-[11px] font-bold transition cursor-pointer">
                                     Jadikan Artikel
                                </button>
                                <form action="{{ route('admin.activity.destroy', $exp->id) }}" method="POST" onsubmit="return confirm('Hapus kegiatan ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 transition cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-xs text-slate-400 py-6">Tidak ada arsip kegiatan selesai.</p>
                    @endforelse
                </div>
            </div>

            <!-- TAB 3: WARTA & ARTIKEL -->
            <div id="tab-artikel" class="glass-card p-5 rounded-3xl space-y-3 hidden">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <span class="text-xs font-bold text-slate-400">Artikel dokumentasi yang tampil di portal karyawan</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @forelse($artikels as $art)
                        <div class="p-4 rounded-2xl bg-white border border-slate-100 shadow-2xs flex flex-col justify-between">
                            <div>
                                <div class="w-full h-32 bg-slate-100 rounded-xl mb-3 overflow-hidden">
                                    @if($art->foto)
                                        <img src="{{ asset('storage/' . $art->foto) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-slate-400 text-xs font-semibold">
                                            Tanpa Foto
                                        </div>
                                    @endif
                                </div>
                                <span class="text-[10px] font-bold text-blue-700">{{ \Carbon\Carbon::parse($art->tanggal_kegiatan)->format('d M Y') }}</span>
                                <h3 class="text-xs font-extrabold text-slate-800 line-clamp-1 mt-0.5">{{ $art->judul }}</h3>
                                <p class="text-[11px] text-slate-500 line-clamp-2 mt-1">{{ $art->deskripsi }}</p>
                            </div>
                            <div class="pt-3 mt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                                <button type="button" onclick="openEditActivityModal({{ $art->id }}, '{{ addslashes($art->judul) }}', '{{ $art->tipe }}', '{{ $art->status ?? 'Terlaksana' }}', '{{ $art->tanggal_kegiatan }}', '{{ addslashes($art->lokasi) }}', '{{ addslashes(str_replace(["\r", "\n"], ' ', $art->deskripsi)) }}')" class="text-[11px] text-blue-600 font-bold hover:underline cursor-pointer">
                                    Edit
                                </button>
                                <span class="text-slate-300">•</span>
                                <form action="{{ route('admin.activity.destroy', $art->id) }}" method="POST" onsubmit="return confirm('Hapus artikel ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-[11px] text-rose-500 font-bold hover:underline cursor-pointer">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-2 text-center text-xs text-slate-400 py-6">Belum ada artikel warta yang dipublikasikan.</div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</div>

<!-- MODAL EDIT KEGIATAN -->
<div id="editActivityModal" class="fixed inset-0 z-50 hidden bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="w-full max-w-lg p-6 rounded-3xl bg-white shadow-2xl relative max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-4 border-b border-slate-100 pb-3">
            <h3 class="text-sm font-extrabold text-slate-800">Edit Data Publikasi</h3>
            <button type="button" onclick="closeEditActivityModal()" class="text-slate-400 hover:text-slate-600 text-lg leading-none cursor-pointer">✕</button>
        </div>

        <form id="editActivityForm" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Tipe Publikasi</label>
                <select name="tipe" id="edit_tipe" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-bold text-blue-700 outline-none">
                    <option value="agenda">Agenda Kegiatan</option>
                    <option value="artikel">Warta & Artikel</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Judul</label>
                <input type="text" name="judul" id="edit_judul" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs outline-none">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Tanggal</label>
                    <input type="date" name="tanggal_kegiatan" id="edit_tanggal" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-2xl text-xs outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Status</label>
                    <select name="status" id="edit_status" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-2xl text-xs outline-none">
                        <option value="Mendatang">Mendatang</option>
                        <option value="Terlaksana">Terlaksana</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Lokasi</label>
                <input type="text" name="lokasi" id="edit_lokasi" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Upload / Ganti Foto</label>
                <input type="file" name="foto" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-blue-50 file:text-blue-700">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Uraian / Isi Narasi</label>
                <textarea name="deskripsi" id="edit_deskripsi" rows="4" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs outline-none"></textarea>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <button type="button" onclick="closeEditActivityModal()" class="w-1/2 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-2xl text-xs font-bold transition cursor-pointer">Batal</button>
                <button type="submit" class="w-1/2 py-2.5 bg-blue-700 hover:bg-blue-800 text-white rounded-2xl text-xs font-bold transition cursor-pointer">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function switchTab(tab) {
        ['aktif', 'selesai', 'artikel'].forEach(t => {
            const el = document.getElementById(`tab-${t}`);
            const btn = document.getElementById(`tab-${t}-btn`);
            if (t === tab) {
                el.classList.remove('hidden');
                btn.className = "px-4 py-2 rounded-xl text-xs font-extrabold transition cursor-pointer bg-white text-blue-700 shadow-xs";
            } else {
                el.classList.add('hidden');
                btn.className = "px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:text-slate-900 transition cursor-pointer";
            }
        });
    }

    function openEditActivityModal(id, judul, tipe, status, tanggal, lokasi, deskripsi) {
        const form = document.getElementById('editActivityForm');
        form.action = `/admin/activity/${id}`;
        document.getElementById('edit_judul').value = judul;
        document.getElementById('edit_tipe').value = tipe;
        document.getElementById('edit_status').value = status;
        document.getElementById('edit_tanggal').value = tanggal;
        document.getElementById('edit_lokasi').value = lokasi;
        document.getElementById('edit_deskripsi').value = deskripsi;
        document.getElementById('editActivityModal').classList.remove('hidden');
    }

    function closeEditActivityModal() {
        document.getElementById('editActivityModal').classList.add('hidden');
    }

    function openConvertToArticleModal(id, judul, tanggal, lokasi, deskripsi) {
        openEditActivityModal(id, judul, 'artikel', 'Terlaksana', tanggal, lokasi, deskripsi);
    }
</script>
@endsection