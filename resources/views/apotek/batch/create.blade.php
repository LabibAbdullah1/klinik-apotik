@extends('layouts.app')

@section('title', 'Penerimaan Stok Batch Obat Baru')
@section('page_title', 'Penerimaan Batch Obat Masuk')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm">
        <div class="flex items-center justify-between pb-4 border-b border-rose-100 mb-6">
            <div>
                <h2 class="text-base font-bold text-rose-950">Penerimaan Faktur Batch Obat</h2>
                <p class="text-xs text-slate-500">Stok total master obat otomatis bertambah sesuai jumlah stok awal batch ini.</p>
            </div>
            <a href="{{ route('apotek.batch.index') }}" class="px-3.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-900 text-xs font-semibold rounded-xl border border-rose-200 transition">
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

        <form action="{{ route('apotek.batch.store') }}" method="POST" class="space-y-4 text-xs">
            @csrf

            <div>
                <label for="obat_id" class="block font-bold text-rose-950 mb-1">
                    Pilih Master Obat <span class="text-rose-600">*</span>
                </label>
                <select id="obat_id" name="obat_id" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white">
                    <option value="">-- Pilih Obat --</option>
                    @foreach ($obats as $obat)
                        <option value="{{ $obat->obat_id }}" {{ (string) old('obat_id', $selectedObatId) === (string) $obat->obat_id ? 'selected' : '' }}>
                            {{ $obat->nama_obat }} ({{ $obat->satuan }}) — Stok Total Saat Ini: {{ $obat->stok_total }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="nomor_batch" class="block font-bold text-rose-950 mb-1">
                        Nomor Batch Pabrik <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" id="nomor_batch" name="nomor_batch" value="{{ old('nomor_batch') }}" required
                           placeholder="Contoh: BTH-2026-X01"
                           class="w-full px-3.5 py-2.5 font-mono uppercase font-semibold rounded-xl border border-rose-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white">
                </div>

                <div>
                    <label for="lokasi_rak" class="block font-bold text-rose-950 mb-1">
                        Lokasi Rak Penyimpanan <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" id="lokasi_rak" name="lokasi_rak" value="{{ old('lokasi_rak', 'RAK-A1') }}" required
                           placeholder="Contoh: RAK-A1, RAK-KULKAS-B"
                           class="w-full px-3.5 py-2.5 font-mono uppercase font-semibold rounded-xl border border-rose-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="tanggal_produksi" class="block font-bold text-rose-950 mb-1">
                        Tanggal Produksi <span class="text-rose-600">*</span>
                    </label>
                    <input type="date" id="tanggal_produksi" name="tanggal_produksi" value="{{ old('tanggal_produksi', now()->toDateString()) }}" required
                           max="{{ now()->toDateString() }}"
                           class="w-full px-3.5 py-2.5 font-mono rounded-xl border border-rose-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white">
                </div>

                <div>
                    <label for="tanggal_kedaluwarsa" class="block font-bold text-rose-950 mb-1">
                        Tanggal Kedaluwarsa (Expired Date) <span class="text-rose-600">*</span>
                    </label>
                    <input type="date" id="tanggal_kedaluwarsa" name="tanggal_kedaluwarsa" value="{{ old('tanggal_kedaluwarsa', now()->addYear()->toDateString()) }}" required
                           min="{{ now()->addDay()->toDateString() }}"
                           class="w-full px-3.5 py-2.5 font-mono font-bold rounded-xl border border-rose-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white">
                    <span class="text-[10px] text-slate-400 mt-1 block">Digunakan oleh algoritma FEFO untuk urutan pengeluaran obat.</span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="stok_awal" class="block font-bold text-rose-950 mb-1">
                        Jumlah Stok Masuk (Unit) <span class="text-rose-600">*</span>
                    </label>
                    <input type="number" id="stok_awal" name="stok_awal" value="{{ old('stok_awal', 100) }}" min="1" required
                           class="w-full px-3.5 py-2.5 font-mono font-bold rounded-xl border border-rose-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white">
                </div>

                <div>
                    <label for="harga_beli" class="block font-bold text-rose-950 mb-1">
                        Harga Beli Faktur Satuan (Rp) <span class="text-rose-600">*</span>
                    </label>
                    <input type="number" step="100" id="harga_beli" name="harga_beli" value="{{ old('harga_beli', 3500) }}" min="0" required
                           class="w-full px-3.5 py-2.5 font-mono rounded-xl border border-rose-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white">
                </div>
            </div>

            <div class="p-4 bg-emerald-50/70 border border-emerald-200 rounded-2xl text-[11px] text-emerald-900 flex items-start space-x-2">
                <svg class="w-5 h-5 text-emerald-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <strong class="font-bold block">Sinkronisasi Database Otomatis:</strong>
                    Penyimpanan batch ini akan memicu trigger database <code class="font-mono font-bold bg-white px-1 py-0.5 rounded">trg_obat_batch_after_insert</code> untuk memperbarui nilai <code class="font-mono font-bold bg-white px-1 py-0.5 rounded">obat.stok_total</code> secara instan dan mencatat mutasi ke <code class="font-mono font-bold bg-white px-1 py-0.5 rounded">audit_log_aktivitas</code>.
                </div>
            </div>

            <div class="pt-4 border-t border-rose-100 flex items-center justify-end space-x-2">
                <a href="{{ route('apotek.batch.index') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-sm transition">
                    Terima & Simpan Batch Obat
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
