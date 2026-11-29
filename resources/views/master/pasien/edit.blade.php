@extends('layouts.app')

@section('title', 'Ubah Data Pasien')
@section('page_title', 'Perbarui Informasi Pasien')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center space-x-3 mb-2">
        <a href="{{ route('pasien.show', $pasien) }}" class="p-2 rounded-xl border border-rose-200 text-rose-800 hover:bg-white transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
        </a>
        <div>
            <h2 class="text-lg font-bold text-rose-950">Perbarui Data: {{ $pasien->nama_pasien }}</h2>
            <p class="text-xs font-mono text-rose-900 font-semibold">{{ $pasien->no_rm }}</p>
        </div>
    </div>

    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-rose-100 shadow-sm">
        <form method="POST" action="{{ route('pasien.update', $pasien) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="nik" class="block text-xs font-semibold text-rose-950 mb-1">NIK (16 Digit)</label>
                    <input type="text" id="nik" name="nik" value="{{ old('nik', $pasien->nik) }}" required maxlength="16"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none font-mono">
                    @error('nik') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="nama_pasien" class="block text-xs font-semibold text-rose-950 mb-1">Nama Pasien</label>
                    <input type="text" id="nama_pasien" name="nama_pasien" value="{{ old('nama_pasien', $pasien->nama_pasien) }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">
                    @error('nama_pasien') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="tanggal_lahir" class="block text-xs font-semibold text-rose-950 mb-1">Tanggal Lahir</label>
                    <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $pasien->tanggal_lahir?->format('Y-m-d')) }}" required max="{{ date('Y-m-d') }}"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none font-mono">
                    @error('tanggal_lahir') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="jenis_kelamin" class="block text-xs font-semibold text-rose-950 mb-1">Jenis Kelamin</label>
                    <select id="jenis_kelamin" name="jenis_kelamin" required class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">
                        <option value="L" {{ old('jenis_kelamin', $pasien->jenis_kelamin) === 'L' ? 'selected' : '' }}>Laki-Laki (L)</option>
                        <option value="P" {{ old('jenis_kelamin', $pasien->jenis_kelamin) === 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                    </select>
                </div>

                <div>
                    <label for="golongan_darah" class="block text-xs font-semibold text-rose-950 mb-1">Golongan Darah</label>
                    <select id="golongan_darah" name="golongan_darah" class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">
                        @foreach (['Tidak Diketahui', 'A', 'B', 'AB', 'O'] as $goldar)
                            <option value="{{ $goldar }}" {{ old('golongan_darah', $pasien->golongan_darah) === $goldar ? 'selected' : '' }}>
                                {{ $goldar }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="alamat" class="block text-xs font-semibold text-rose-950 mb-1">Alamat Lengkap</label>
                <textarea id="alamat" name="alamat" rows="2" required class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">{{ old('alamat', $pasien->alamat) }}</textarea>
                @error('alamat') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div>
                    <label for="kelurahan" class="block text-xs font-semibold text-rose-950 mb-1">Kelurahan</label>
                    <input type="text" id="kelurahan" name="kelurahan" value="{{ old('kelurahan', $pasien->kelurahan) }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">
                </div>
                <div>
                    <label for="kecamatan" class="block text-xs font-semibold text-rose-950 mb-1">Kecamatan</label>
                    <input type="text" id="kecamatan" name="kecamatan" value="{{ old('kecamatan', $pasien->kecamatan) }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">
                </div>
                <div>
                    <label for="kota" class="block text-xs font-semibold text-rose-950 mb-1">Kota</label>
                    <input type="text" id="kota" name="kota" value="{{ old('kota', $pasien->kota) }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">
                </div>
                <div>
                    <label for="no_hp" class="block text-xs font-semibold text-rose-950 mb-1">No. WhatsApp / HP</label>
                    <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $pasien->no_hp) }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none font-mono">
                    @error('no_hp') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="riwayat_alergi" class="block text-xs font-semibold text-rose-950 mb-1">Riwayat Alergi</label>
                <input type="text" id="riwayat_alergi" name="riwayat_alergi" value="{{ old('riwayat_alergi', $pasien->riwayat_alergi) }}"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">
                @error('riwayat_alergi') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-5 border-t border-rose-100 flex justify-end space-x-2">
                <a href="{{ route('pasien.show', $pasien) }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-medium text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 shadow-sm transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
