@extends('layouts.app')

@section('title', 'Pendaftaran Pasien Baru')
@section('page_title', 'Registrasi Pasien Baru')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center space-x-3 mb-2">
        <a href="{{ route('pasien.index') }}" class="p-2 rounded-xl border border-rose-200 text-rose-800 hover:bg-white transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
        </a>
        <div>
            <h2 class="text-lg font-bold text-rose-950">Registrasi Pasien Baru</h2>
            <p class="text-xs text-slate-500">Nomor Rekam Medis akan diterbitkan otomatis berurutan.</p>
        </div>
    </div>

    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-rose-100 shadow-sm">
        <form method="POST" action="{{ route('pasien.store') }}" class="space-y-5">
            @csrf

            <!-- Suggested No RM Banner -->
            <div class="p-4 rounded-2xl bg-rose-50/70 border border-rose-100 flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-rose-800">Nomor Rekam Medis Otomatis</span>
                    <div class="text-lg font-black font-mono text-rose-950">{{ $suggestedNoRm }}</div>
                </div>
                <span class="text-xs text-rose-700 bg-white px-2.5 py-1 rounded-lg border border-rose-200">
                    Format: RM-{{ date('Y') }}-XXXXX
                </span>
            </div>

            <!-- Identity Information -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="nik" class="block text-xs font-semibold text-rose-950 mb-1">
                        Nomor Induk Kependudukan (NIK) <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" id="nik" name="nik" value="{{ old('nik') }}" required maxlength="16" placeholder="Contoh: 1471081504920001"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none font-mono">
                    <p class="text-[10px] text-slate-400 mt-1">Wajib 16 digit angka sesuai KTP.</p>
                    @error('nik') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="nama_pasien" class="block text-xs font-semibold text-rose-950 mb-1">
                        Nama Lengkap Pasien <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" id="nama_pasien" name="nama_pasien" value="{{ old('nama_pasien') }}" required placeholder="Contoh: Budi Santoso"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">
                    @error('nama_pasien') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Demographics -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="tanggal_lahir" class="block text-xs font-semibold text-rose-950 mb-1">
                        Tanggal Lahir <span class="text-rose-600">*</span>
                    </label>
                    <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required max="{{ date('Y-m-d') }}"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none font-mono">
                    @error('tanggal_lahir') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="jenis_kelamin" class="block text-xs font-semibold text-rose-950 mb-1">
                        Jenis Kelamin <span class="text-rose-600">*</span>
                    </label>
                    <select id="jenis_kelamin" name="jenis_kelamin" required class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">
                        <option value="">-- Pilih --</option>
                        <option value="L" {{ old('jenis_kelamin') === 'L' ? 'selected' : '' }}>Laki-Laki (L)</option>
                        <option value="P" {{ old('jenis_kelamin') === 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                    </select>
                    @error('jenis_kelamin') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="golongan_darah" class="block text-xs font-semibold text-rose-950 mb-1">
                        Golongan Darah
                    </label>
                    <select id="golongan_darah" name="golongan_darah" class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">
                        @foreach (['Tidak Diketahui', 'A', 'B', 'AB', 'O'] as $goldar)
                            <option value="{{ $goldar }}" {{ old('golongan_darah', 'Tidak Diketahui') === $goldar ? 'selected' : '' }}>
                                {{ $goldar }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Address and Contacts -->
            <div>
                <label for="alamat" class="block text-xs font-semibold text-rose-950 mb-1">
                    Alamat Lengkap (Jalan, RT/RW, No. Rumah) <span class="text-rose-600">*</span>
                </label>
                <textarea id="alamat" name="alamat" rows="2" required placeholder="Contoh: Jl. HR. Soebrantas Km. 12 No. 45"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">{{ old('alamat') }}</textarea>
                @error('alamat') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div>
                    <label for="kelurahan" class="block text-xs font-semibold text-rose-950 mb-1">Kelurahan</label>
                    <input type="text" id="kelurahan" name="kelurahan" value="{{ old('kelurahan', 'Tuah Karya') }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">
                    @error('kelurahan') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="kecamatan" class="block text-xs font-semibold text-rose-950 mb-1">Kecamatan</label>
                    <input type="text" id="kecamatan" name="kecamatan" value="{{ old('kecamatan', 'Tuah Madani') }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">
                    @error('kecamatan') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="kota" class="block text-xs font-semibold text-rose-950 mb-1">Kota</label>
                    <input type="text" id="kota" name="kota" value="{{ old('kota', 'Pekanbaru') }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">
                    @error('kota') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="no_hp" class="block text-xs font-semibold text-rose-950 mb-1">No. WhatsApp / HP</label>
                    <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" required placeholder="0813xxxxxxxx"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none font-mono">
                    @error('no_hp') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Allergy Notes -->
            <div>
                <label for="riwayat_alergi" class="block text-xs font-semibold text-rose-950 mb-1">
                    Riwayat Alergi Obat / Makanan (Sangat penting untuk keamanan resep)
                </label>
                <input type="text" id="riwayat_alergi" name="riwayat_alergi" value="{{ old('riwayat_alergi') }}" placeholder="Contoh: Alergi Penisilin / Tidak ada"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">
                @error('riwayat_alergi') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-5 border-t border-rose-100 flex justify-end space-x-2">
                <a href="{{ route('pasien.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-medium text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 shadow-sm transition">
                    Simpan & Terbitkan No. RM
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
