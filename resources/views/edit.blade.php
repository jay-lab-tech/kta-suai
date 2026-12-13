@extends('layouts.app')
@section('title', 'Edit Anggota')

@section('content')
    <div class="w-full">
        <div class="glass-card rounded-3xl p-6 sm:p-8 w-full">
            <div class="mb-6">
                <h2 class="text-xl font-extrabold text-slate-800">Edit Anggota KTA</h2>
                <p class="text-xs text-slate-500 mt-0.5">Perbarui data anggota {{ $member->nama }}</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-4 glass-card border-l-4 border-l-rose-500 text-rose-700 text-xs rounded-2xl">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('member.update', $member->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5">Nomor KTA</label>
                        <input type="text" name="nomor_kta" value="{{ old('nomor_kta', $member->nomor_kta) }}" required class="w-full px-4 py-3 bg-white/70 border border-slate-200/80 rounded-2xl text-xs focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5">NIK Pegawai</label>
                        <input type="text" name="nik" value="{{ old('nik', $member->nik) }}" required class="w-full px-4 py-3 bg-white/70 border border-slate-200/80 rounded-2xl text-xs focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-xs">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ old('nama', $member->nama) }}" required class="w-full px-4 py-3 bg-white/70 border border-slate-200/80 rounded-2xl text-xs focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-xs">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $member->tempat_lahir) }}" required class="w-full px-4 py-3 bg-white/70 border border-slate-200/80 rounded-2xl text-xs focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $member->tanggal_lahir) }}" required class="w-full px-4 py-3 bg-white/70 border border-slate-200/80 rounded-2xl text-xs focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-xs">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5">Jenis Kelamin</label>
                        <select name="jenis_kelamin" required class="w-full px-4 py-3 bg-white/70 border border-slate-200/80 rounded-2xl text-xs focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-xs">
                            <option value="Laki-laki" {{ $member->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ $member->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5">Agama</label>
                        <input type="text" name="agama" value="{{ old('agama', $member->agama) }}" required class="w-full px-4 py-3 bg-white/70 border border-slate-200/80 rounded-2xl text-xs focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-xs">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Alamat</label>
                    <textarea name="alamat" rows="3" required class="w-full px-4 py-3 bg-white/70 border border-slate-200/80 rounded-2xl text-xs focus:outline-none focus:ring-2 focus:ring-blue-500 transition shadow-xs">{{ old('alamat', $member->alamat) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Ganti Pasfoto (Kosongkan jika tidak diganti)</label>
                    <input type="file" name="foto" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-500/10 file:text-blue-700 hover:file:bg-blue-500/20 transition">
                </div>

                <div class="pt-3">
                    <button type="submit" class="w-full bg-gradient-to-r from-blue-700 to-blue-500 hover:from-blue-800 hover:to-blue-600 text-white font-bold py-3.5 rounded-2xl text-xs shadow-md shadow-blue-700/20 transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection