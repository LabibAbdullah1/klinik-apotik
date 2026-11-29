@extends('layouts.app')

@section('title', 'Tambah Master Obat Baru')
@section('page_title', 'Form Registrasi Obat')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm">
        <div class="flex items-center justify-between pb-4 border-b border-rose-100 mb-6">
            <div>
                <h2 class="text-base font-bold text-rose-950">Registrasi Master Obat Baru</h2>
                <p class="text-xs text-slate-500">Isi spesifikasi obat sesuai registrasi BPOM & Kemenkes.</p>
            </div>
            <a href="{{ route('apotek.obat.index') }}" class="px-3.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-900 text-xs font-semibold rounded-xl border border-rose-200 transition">
                ← Kembali
            </a>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-rose-50 border border-rose-200 rounded-2xl text-xs text-rose-900 space-y-1">
                <div class="font-bold">Mohon perbaiki data input:</div>
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('apotek.obat.store') }}" method="POST" class="space-y-4 text-xs">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="kode_obat" class="block font-bold text-rose-950 mb-1">
                        Kode Obat <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" id="kode_obat" name="kode_obat" value="{{ old('kode_obat') }}" required
                           placeholder="Contoh: OBT-PCT-500"
                           class="w-full px-3.5 py-2.5 font-mono font-semibold rounded-xl border border-rose-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white">
                </div>

                <div>
                    <label for="nama_obat" class="block font-bold text-rose-950 mb-1">
                        Nama Obat (Dagang/Generik) <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" id="nama_obat" name="nama_obat" value="{{ old('nama_obat') }}" required
                           placeholder="Contoh: Paracetamol 500mg"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="zat_aktif" class="block font-bold text-rose-950 mb-1">
                        Komposisi Zat Aktif <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" id="zat_aktif" name="zat_aktif" value="{{ old('zat_aktif') }}" required
                           placeholder="Contoh: Paracetamol 500 mg"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white">
                </div>

                <div>
                    <label for="golongan_obat" class="block font-bold text-rose-950 mb-1">
                        Golongan Regulasi Kemenkes <span class="text-rose-600">*</span>
                    </label>
                    <select id="golongan_obat" name="golongan_obat" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white">
                        <option value="">-- Pilih Golongan Obat --</option>
                        @foreach ($golonganOptions as $g)
                            <option value="{{ $g }}" {{ old('golongan_obat') === $g ? 'selected' : '' }}>
                                Golongan {{ $g }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="bentuk_sediaan" class="block font-bold text-rose-950 mb-1">
                        Bentuk Sediaan <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" list="sediaan_list" id="bentuk_sediaan" name="bentuk_sediaan" value="{{ old('bentuk_sediaan', 'Tablet') }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white">
                    <datalist id="sediaan_list">
                        @foreach ($bentukSediaanOptions as $bs)
                            <option value="{{ $bs }}"></option>
                        @endforeach
                    </datalist>
                </div>

                <div>
                    <label for="satuan" class="block font-bold text-rose-950 mb-1">
                        Satuan Kemasan <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" list="satuan_list" id="satuan" name="satuan" value="{{ old('satuan', 'Strip') }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white">
                    <datalist id="satuan_list">
                        @foreach ($satuanOptions as $st)
                            <option value="{{ $st }}"></option>
                        @endforeach
                    </datalist>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="stok_minimum" class="block font-bold text-rose-950 mb-1">
                        Batas Minimum Buffer Stok <span class="text-rose-600">*</span>
                    </label>
                    <input type="number" id="stok_minimum" name="stok_minimum" value="{{ old('stok_minimum', 10) }}" min="0" required
                           class="w-full px-3.5 py-2.5 font-mono rounded-xl border border-rose-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white">
                    <span class="text-[10px] text-slate-400 mt-1 block">Peringatan otomatis muncul jika stok total $\le$ batas ini.</span>
                </div>

                <div>
                    <label for="harga_jual" class="block font-bold text-rose-950 mb-1">
                        Harga Jual Pasien (Rp) <span class="text-rose-600">*</span>
                    </label>
                    <input type="number" step="100" id="harga_jual" name="harga_jual" value="{{ old('harga_jual', 5000) }}" min="0" required
                           class="w-full px-3.5 py-2.5 font-mono rounded-xl border border-rose-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white">
                </div>
            </div>

            <div class="pt-4 border-t border-rose-100 flex items-center justify-end space-x-2">
                <a href="{{ route('apotek.obat.index') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl shadow-sm shadow-rose-600/20 transition">
                    Simpan Master Obat
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
