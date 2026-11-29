@extends('layouts.app')

@section('title', 'Edit Jadwal Praktik')
@section('page_title', 'Ubah Jadwal Praktik')

@section('content')
<div class="max-w-xl mx-auto space-y-6">
    <div class="flex items-center space-x-3 mb-2">
        <a href="{{ route('admin.jadwal.index') }}" class="p-2 rounded-xl border border-rose-200 text-rose-800 hover:bg-white transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
        </a>
        <h2 class="text-lg font-bold text-rose-950">Edit Jadwal: {{ $jadwal->poli->nama_poli }} ({{ $jadwal->hari_praktik }})</h2>
    </div>

    <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm">
        <form method="POST" action="{{ route('admin.jadwal.update', $jadwal) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="poli_id" class="block text-xs font-semibold text-rose-950 mb-1">Poli Pelayanan</label>
                <select id="poli_id" name="poli_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">
                    @foreach ($polis as $p)
                        <option value="{{ $p->poli_id }}" {{ old('poli_id', $jadwal->poli_id) == $p->poli_id ? 'selected' : '' }}>
                            {{ $p->nama_poli }} ({{ $p->kode_poli }})
                        </option>
                    @endforeach
                </select>
                @error('poli_id') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="dokter_id" class="block text-xs font-semibold text-rose-950 mb-1">Dokter Bertugas</label>
                <select id="dokter_id" name="dokter_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">
                    @foreach ($dokters as $d)
                        <option value="{{ $d->dokter_id }}" {{ old('dokter_id', $jadwal->dokter_id) == $d->dokter_id ? 'selected' : '' }}>
                            {{ $d->nama_dokter }} ({{ $d->spesialisasi }})
                        </option>
                    @endforeach
                </select>
                @error('dokter_id') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="hari_praktik" class="block text-xs font-semibold text-rose-950 mb-1">Hari Praktik</label>
                <select id="hari_praktik" name="hari_praktik" required class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">
                    @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari)
                        <option value="{{ $hari }}" {{ old('hari_praktik', $jadwal->hari_praktik) == $hari ? 'selected' : '' }}>{{ $hari }}</option>
                    @endforeach
                </select>
                @error('hari_praktik') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="jam_mulai" class="block text-xs font-semibold text-rose-950 mb-1">Jam Mulai</label>
                    <input type="text" id="jam_mulai" name="jam_mulai" value="{{ old('jam_mulai', substr($jadwal->jam_mulai, 0, 5)) }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none font-mono">
                    @error('jam_mulai') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="jam_selesai" class="block text-xs font-semibold text-rose-950 mb-1">Jam Selesai</label>
                    <input type="text" id="jam_selesai" name="jam_selesai" value="{{ old('jam_selesai', substr($jadwal->jam_selesai, 0, 5)) }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none font-mono">
                    @error('jam_selesai') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="kuota_harian" class="block text-xs font-semibold text-rose-950 mb-1">Kuota Harian (1-100)</label>
                    <input type="number" id="kuota_harian" name="kuota_harian" value="{{ old('kuota_harian', $jadwal->kuota_harian) }}" required min="1" max="100"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none font-mono">
                    @error('kuota_harian') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="status_jadwal" class="block text-xs font-semibold text-rose-950 mb-1">Status Jadwal</label>
                    <select id="status_jadwal" name="status_jadwal" class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">
                        <option value="Aktif" {{ old('status_jadwal', $jadwal->status_jadwal) === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Libur" {{ old('status_jadwal', $jadwal->status_jadwal) === 'Libur' ? 'selected' : '' }}>Libur</option>
                        <option value="Nonaktif" {{ old('status_jadwal', $jadwal->status_jadwal) === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
            </div>

            <div class="pt-4 border-t border-rose-100 flex justify-end space-x-2">
                <a href="{{ route('admin.jadwal.index') }}" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-medium text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2 rounded-xl text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 shadow-sm transition">
                    Perbarui Jadwal
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
