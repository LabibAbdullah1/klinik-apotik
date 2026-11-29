@extends('layouts.app')

@section('title', 'Edit Dokter')
@section('page_title', 'Ubah Data Dokter Praktik')

@section('content')
<div class="max-w-xl mx-auto space-y-6">
    <div class="flex items-center space-x-3 mb-2">
        <a href="{{ route('admin.dokter.index') }}" class="p-2 rounded-xl border border-rose-200 text-rose-800 hover:bg-white transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
        </a>
        <h2 class="text-lg font-bold text-rose-950">Edit Data: {{ $dokter->nama_dokter }}</h2>
    </div>

    <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm">
        <form method="POST" action="{{ route('admin.dokter.update', $dokter) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="nama_dokter" class="block text-xs font-semibold text-rose-950 mb-1">Nama Lengkap Dokter</label>
                <input type="text" id="nama_dokter" name="nama_dokter" value="{{ old('nama_dokter', $dokter->nama_dokter) }}" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">
                @error('nama_dokter') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="no_sip" class="block text-xs font-semibold text-rose-950 mb-1">Nomor SIP</label>
                    <input type="text" id="no_sip" name="no_sip" value="{{ old('no_sip', $dokter->no_sip) }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none font-mono">
                    @error('no_sip') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="no_str" class="block text-xs font-semibold text-rose-950 mb-1">Nomor STR</label>
                    <input type="text" id="no_str" name="no_str" value="{{ old('no_str', $dokter->no_str) }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none font-mono">
                    @error('no_str') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="spesialisasi" class="block text-xs font-semibold text-rose-950 mb-1">Spesialisasi</label>
                    <input type="text" id="spesialisasi" name="spesialisasi" value="{{ old('spesialisasi', $dokter->spesialisasi) }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">
                    @error('spesialisasi') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="no_telepon" class="block text-xs font-semibold text-rose-950 mb-1">Telepon / WhatsApp</label>
                    <input type="text" id="no_telepon" name="no_telepon" value="{{ old('no_telepon', $dokter->no_telepon) }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none font-mono">
                    @error('no_telepon') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="user_id" class="block text-xs font-semibold text-rose-950 mb-1">Akun Pengguna</label>
                <select id="user_id" name="user_id" class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">
                    <option value="">-- Tanpa Akun Pengguna --</option>
                    @foreach ($users as $u)
                        <option value="{{ $u->user_id }}" {{ old('user_id', $dokter->user_id) == $u->user_id ? 'selected' : '' }}>
                            {{ $u->nama_lengkap }} ({{ $u->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="status_aktif" class="block text-xs font-semibold text-rose-950 mb-1">Status Praktik</label>
                <select id="status_aktif" name="status_aktif" class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">
                    <option value="1" {{ old('status_aktif', $dokter->status_aktif) == 1 ? 'selected' : '' }}>Aktif Praktik</option>
                    <option value="0" {{ old('status_aktif', $dokter->status_aktif) == 0 ? 'selected' : '' }}>Nonaktif / Cuti</option>
                </select>
            </div>

            <div class="pt-4 border-t border-rose-100 flex justify-end space-x-2">
                <a href="{{ route('admin.dokter.index') }}" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-medium text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2 rounded-xl text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 shadow-sm transition">
                    Perbarui Data Dokter
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
