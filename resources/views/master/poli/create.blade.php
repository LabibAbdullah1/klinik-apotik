@extends('layouts.app')

@section('title', 'Tambah Poli Baru')
@section('page_title', 'Tambah Poli Pelayanan')

@section('content')
<div class="max-w-xl mx-auto space-y-6">
    <div class="flex items-center space-x-3 mb-2">
        <a href="{{ route('admin.poli.index') }}" class="p-2 rounded-xl border border-rose-200 text-rose-800 hover:bg-white transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
        </a>
        <h2 class="text-lg font-bold text-rose-950">Formulir Tambah Poli Baru</h2>
    </div>

    <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm">
        <form method="POST" action="{{ route('admin.poli.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="kode_poli" class="block text-xs font-semibold text-rose-950 mb-1">Kode Poli (Maks. 10 Karakter)</label>
                <input type="text" id="kode_poli" name="kode_poli" value="{{ old('kode_poli') }}" required placeholder="Contoh: POL-THT"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none uppercase font-mono">
                @error('kode_poli') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="nama_poli" class="block text-xs font-semibold text-rose-950 mb-1">Nama Poli Pelayanan</label>
                <input type="text" id="nama_poli" name="nama_poli" value="{{ old('nama_poli') }}" required placeholder="Contoh: Poli THT & Bedah Ringan"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">
                @error('nama_poli') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="lokasi_ruangan" class="block text-xs font-semibold text-rose-950 mb-1">Lokasi Ruangan / Lantai</label>
                <input type="text" id="lokasi_ruangan" name="lokasi_ruangan" value="{{ old('lokasi_ruangan', 'Lantai 1') }}" required placeholder="Contoh: Lantai 2 - Ruang 204"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">
                @error('lokasi_ruangan') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="status_aktif" class="block text-xs font-semibold text-rose-950 mb-1">Status Operasional Poli</label>
                <select id="status_aktif" name="status_aktif" class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">
                    <option value="1" {{ old('status_aktif', 1) == 1 ? 'selected' : '' }}>Aktif (Menerima Antrean)</option>
                    <option value="0" {{ old('status_aktif') === '0' ? 'selected' : '' }}>Nonaktif / Renovasi</option>
                </select>
            </div>

            <div class="pt-4 border-t border-rose-100 flex justify-end space-x-2">
                <a href="{{ route('admin.poli.index') }}" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-medium text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2 rounded-xl text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 shadow-sm transition">
                    Simpan Poli
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
