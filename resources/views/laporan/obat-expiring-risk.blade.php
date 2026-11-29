@extends('layouts.app')

@section('title', 'Laporan Risiko Aset Obat Kedaluwarsa')
@section('page_title', 'Laporan Analitik: Estimasi Nilai Risiko Obat Kedaluwarsa')

@section('content')
<div class="space-y-6">
    <!-- Header & Action Bar -->
    <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex items-center space-x-3">
                <h2 class="text-lg font-bold text-rose-950">Daftar Obat Mendekati Kedaluwarsa & Nilai Aset Risiko</h2>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-800 border border-red-200">
                    Analisis Finansial Inventori
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">
                Kueri analitik berbasis CTE menghitung nilai aset modal farmasi yang berisiko hangus berdasarkan sisa stok dan harga beli faktur.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('laporan.export', ['type' => 'obat_expiring', 'days' => $selectedDays]) }}"
               class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-sm transition flex items-center space-x-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
                <span>Unduh CSV</span>
            </a>

            <a href="{{ route('laporan.dashboard') }}" class="px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-900 text-xs font-semibold rounded-xl border border-rose-200 transition">
                ← Ringkasan
            </a>
        </div>
    </div>

    <!-- Financial Risk KPI Summary Banner -->
    <div class="bg-gradient-to-r from-red-900 via-rose-900 to-rose-950 text-white p-6 rounded-3xl shadow-lg shadow-rose-950/20 grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <span class="text-[10px] uppercase font-bold text-rose-200 tracking-wider">Total Nilai Aset Berisiko</span>
            <div class="text-3xl font-extrabold font-mono text-amber-300 mt-1">
                Rp {{ number_format($totalNilaiRisiko, 0, ',', '.') }}
            </div>
            <span class="text-[11px] text-rose-200 mt-1 block">Potensi kerugian jika batch tidak terdispensasi/retur</span>
        </div>

        <div>
            <span class="text-[10px] uppercase font-bold text-rose-200 tracking-wider">Jumlah Batch Berisiko</span>
            <div class="text-3xl font-bold font-mono text-white mt-1">
                {{ $totalBatchKritis }} <span class="text-base font-normal text-rose-300">Batch</span>
            </div>
            <span class="text-[11px] text-rose-200 mt-1 block">Tercatat aktif di sistem penyimpanan rak</span>
        </div>

        <div>
            <span class="text-[10px] uppercase font-bold text-rose-200 tracking-wider">Total Kuantitas Fisik</span>
            <div class="text-3xl font-bold font-mono text-white mt-1">
                {{ number_format($totalUnitKritis) }} <span class="text-base font-normal text-rose-300">Unit Fisik</span>
            </div>
            <span class="text-[11px] text-rose-200 mt-1 block">Sisa stok siap pakai pada batch berisiko</span>
        </div>
    </div>

    <!-- Filter Window Days -->
    <div class="bg-white p-5 rounded-2xl border border-rose-100 shadow-sm flex items-center justify-between">
        <form method="GET" action="{{ route('laporan.obat-expiring-risk') }}" class="flex items-center gap-3 text-xs">
            <span class="font-semibold text-slate-700">Rentang Waktu Kedaluwarsa:</span>
            <select name="days" onchange="this.form.submit()"
                    class="px-3.5 py-1.5 rounded-xl border border-rose-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white font-semibold">
                <option value="15" {{ $selectedDays == 15 ? 'selected' : '' }}>15 Hari ke Depan (Kritis Tinggi)</option>
                <option value="30" {{ $selectedDays == 30 ? 'selected' : '' }}>30 Hari ke Depan (Kritis Sedang)</option>
                <option value="60" {{ $selectedDays == 60 ? 'selected' : '' }}>60 Hari ke Depan (Standar Regulasi Apotek)</option>
                <option value="90" {{ $selectedDays == 90 ? 'selected' : '' }}>90 Hari ke Depan (Kuartal Berjalan)</option>
            </select>
        </form>

        <span class="text-xs text-slate-500">
            Window Analisis: <strong class="text-rose-950">&le; {{ $selectedDays }} Hari</strong>
        </span>
    </div>

    <!-- Expiring Batches Table -->
    <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-rose-100 text-xs">
                <thead>
                    <tr class="bg-rose-50/60 text-slate-700 font-semibold text-left">
                        <th class="py-3 px-4">Tingkat Urgensi</th>
                        <th class="py-3 px-4">No. Batch</th>
                        <th class="py-3 px-4">Nama Obat</th>
                        <th class="py-3 px-4">Tgl. ED</th>
                        <th class="py-3 px-4">Sisa Hari</th>
                        <th class="py-3 px-4">Sisa Stok</th>
                        <th class="py-3 px-4 text-right">Harga Beli</th>
                        <th class="py-3 px-4 text-right">Nilai Aset Risiko (Rp)</th>
                        <th class="py-3 px-4 text-center">Lokasi Rak</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-50">
                    @forelse ($batches as $b)
                        @php
                            $badgeStyle = match($b->tingkat_urgensi) {
                                'Kritis Tinggi (Segera Retur)' => 'bg-red-100 text-red-900 border-red-300 font-black animate-pulse',
                                'Kritis Sedang (Prioritas FEFO)' => 'bg-amber-100 text-amber-900 border-amber-300 font-bold',
                                default => 'bg-yellow-50 text-yellow-800 border-yellow-200 font-semibold'
                            };
                        @endphp
                        <tr class="hover:bg-rose-50/20 transition">
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] border {{ $badgeStyle }}">
                                    {{ $b->tingkat_urgensi }}
                                </span>
                            </td>
                            <td class="py-3 px-4 font-mono font-bold text-rose-950">{{ $b->nomor_batch }}</td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-900">{{ $b->nama_obat }}</div>
                                <div class="text-[10px] text-slate-500 font-mono">{{ $b->kode_obat }} ({{ $b->golongan_obat }})</div>
                            </td>
                            <td class="py-3 px-4 font-mono font-bold text-red-700">
                                {{ \Carbon\Carbon::parse($b->tanggal_kedaluwarsa)->format('d/m/Y') }}
                            </td>
                            <td class="py-3 px-4 font-bold font-mono {{ $b->sisa_hari <= 30 ? 'text-red-600' : 'text-amber-700' }}">
                                {{ $b->sisa_hari }} Hari
                            </td>
                            <td class="py-3 px-4 font-mono font-bold text-slate-900">
                                {{ number_format($b->stok_sisa) }} <span class="text-slate-500 font-normal">{{ $b->satuan }}</span>
                            </td>
                            <td class="py-3 px-4 text-right font-mono text-slate-600">
                                Rp {{ number_format($b->harga_beli, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-right font-mono font-bold text-sm text-red-800">
                                Rp {{ number_format($b->nilai_aset_risiko, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="font-mono bg-slate-100 px-2 py-0.5 rounded text-[10px] text-slate-700 font-bold">
                                    {{ $b->lokasi_rak }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-12 text-center text-slate-400">
                                Tidak ada batch obat yang mendekati tanggal kedaluwarsa dalam rentang {{ $selectedDays }} hari ke depan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
