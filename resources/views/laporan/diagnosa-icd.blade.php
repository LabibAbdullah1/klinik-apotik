@extends('layouts.app')

@section('title', 'Laporan 10 Diagnosa Terbanyak per Bab ICD-10')
@section('page_title', 'Laporan Analitik: 10 Diagnosa Terbanyak per Bab ICD-10')

@section('content')
<div class="space-y-6">
    <!-- Header & Action Bar -->
    <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex items-center space-x-3">
                <h2 class="text-lg font-bold text-rose-950">10 Diagnosa Terbanyak per Bab ICD-10</h2>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-purple-100 text-purple-800 border border-purple-200">
                    Window Function DENSE_RANK
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">
                Kueri analitik berbasis hierarki ICD-10 (Bab → Blok → Kategori) menghitung frekuensi diagnosa utama rekam medis.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('laporan.export', ['type' => 'diagnosa_icd', 'start_date' => $startDate, 'end_date' => $endDate]) }}"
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

    <!-- Filter Bar -->
    <div class="bg-white p-5 rounded-2xl border border-rose-100 shadow-sm">
        <form method="GET" action="{{ route('laporan.diagnosa-icd') }}" class="flex flex-wrap items-center gap-3 text-xs">
            <div class="flex items-center space-x-2">
                <span class="font-semibold text-slate-600">Rentang Kunjungan:</span>
                <input type="date" name="start_date" value="{{ $startDate }}"
                       class="px-3 py-1.5 rounded-xl border border-rose-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white">
                <span class="text-slate-400">s/d</span>
                <input type="date" name="end_date" value="{{ $endDate }}"
                       class="px-3 py-1.5 rounded-xl border border-rose-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white">
            </div>

            <button type="submit" class="px-4 py-1.5 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl shadow-sm transition">
                Filter Data
            </button>

            @if ($startDate || $endDate)
                <a href="{{ route('laporan.diagnosa-icd') }}" class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-900 font-semibold rounded-xl border border-rose-200 transition">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Grouped Bab Tables -->
    <div class="space-y-6">
        @forelse ($groupedBab as $namaBab => $items)
            <div class="bg-white rounded-3xl border border-rose-100 shadow-sm overflow-hidden">
                <div class="p-5 bg-gradient-to-r from-purple-50 to-rose-50/30 border-b border-purple-100 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-purple-700">Bab Klasifikasi Penyakit ICD-10</span>
                        <h3 class="text-sm font-bold text-purple-950">{{ $namaBab }}</h3>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-900 border border-purple-200">
                        {{ count($items) }} Diagnosa Teratas
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-rose-100 text-xs">
                        <thead>
                            <tr class="bg-rose-50/40 text-slate-700 font-semibold text-left">
                                <th class="py-2.5 px-4 w-20">Peringkat</th>
                                <th class="py-2.5 px-4 w-28">Kode ICD-10</th>
                                <th class="py-2.5 px-4">Nama Diagnosa Klinis (Kategori Penyakit)</th>
                                <th class="py-2.5 px-4 text-right w-36">Total Kasus Utama</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-rose-50">
                            @foreach ($items as $item)
                                <tr class="hover:bg-purple-50/20 transition">
                                    <td class="py-3 px-4">
                                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg font-bold text-xs bg-purple-100 text-purple-950 font-mono">
                                            #{{ $item->peringkat }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 font-mono font-bold text-purple-950 text-sm">
                                        {{ $item->kode_icd }}
                                    </td>
                                    <td class="py-3 px-4 font-semibold text-slate-900">
                                        {{ $item->nama_penyakit }}
                                    </td>
                                    <td class="py-3 px-4 text-right font-mono font-bold text-sm text-slate-900">
                                        {{ number_format($item->total_kasus) }} <span class="text-xs text-slate-500 font-normal">Pasien</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @empty
            <div class="bg-white p-12 rounded-3xl border border-rose-100 shadow-sm text-center text-slate-400 text-xs">
                Belum ada data diagnosa rekam medis utama yang tercatat pada rentang tanggal tersebut.
            </div>
        @endforelse
    </div>
</div>
@endsection
