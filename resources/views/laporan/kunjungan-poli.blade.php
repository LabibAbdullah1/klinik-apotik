@extends('layouts.app')

@section('title', 'Laporan Kunjungan & Pertumbuhan Poli Bulanan')
@section('page_title', 'Laporan Analitik: Tren Kunjungan & MoM Growth Poli')

@section('content')
<div class="space-y-6">
    <!-- Header & Action Bar -->
    <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex items-center space-x-3">
                <h2 class="text-lg font-bold text-rose-950">Tren Kunjungan per Poli per Bulan (MoM Growth)</h2>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800 border border-blue-200">
                    Window Function LAG
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">
                Kueri analitik menghitung volume pasien rawat jalan dan persentase perubahan volume antar bulan berurutan.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('laporan.export', ['type' => 'kunjungan_poli', 'year' => $selectedYear]) }}"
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

    <!-- Filter Year -->
    <div class="bg-white p-5 rounded-2xl border border-rose-100 shadow-sm flex items-center justify-between">
        <form method="GET" action="{{ route('laporan.kunjungan-poli') }}" class="flex items-center gap-3 text-xs">
            <span class="font-semibold text-slate-700">Tahun Kunjungan:</span>
            <select name="year" onchange="this.form.submit()"
                    class="px-3.5 py-1.5 rounded-xl border border-rose-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white font-semibold">
                @foreach ($availableYears as $yr)
                    <option value="{{ $yr }}" {{ (int) $selectedYear === (int) $yr ? 'selected' : '' }}>Tahun {{ $yr }}</option>
                @endforeach
            </select>
        </form>

        <span class="text-xs text-slate-500">
            Total Entri: <strong class="text-rose-950">{{ count($kunjunganData) }} Bulan/Poli</strong>
        </span>
    </div>

    <!-- Monthly Visits Table -->
    <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-rose-100 text-xs">
                <thead>
                    <tr class="bg-rose-50/60 text-slate-700 font-semibold text-left">
                        <th class="py-3 px-4">Poli Pelayanan</th>
                        <th class="py-3 px-4">Periode Bulan</th>
                        <th class="py-3 px-4 text-right">Kunjungan Bulan Ini</th>
                        <th class="py-3 px-4 text-right">Kunjungan Bulan Sebelumnya (LAG)</th>
                        <th class="py-3 px-4 text-right">Perubahan Volume</th>
                        <th class="py-3 px-4 text-right">Pertumbuhan (MoM Growth %)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-50">
                    @forelse ($kunjunganData as $row)
                        @php
                            $diff = $row->kunjungan_bulan_lalu !== null ? ($row->jumlah_kunjungan - $row->kunjungan_bulan_lalu) : 0;
                        @endphp
                        <tr class="hover:bg-rose-50/20 transition">
                            <td class="py-3 px-4 font-bold text-rose-950">{{ $row->nama_poli }}</td>
                            <td class="py-3 px-4 font-mono font-semibold text-slate-700">{{ $row->periode_bulan }}</td>
                            <td class="py-3 px-4 text-right font-mono font-bold text-slate-900 text-sm">
                                {{ number_format($row->jumlah_kunjungan) }}
                            </td>
                            <td class="py-3 px-4 text-right font-mono text-slate-500">
                                {{ $row->kunjungan_bulan_lalu !== null ? number_format($row->kunjungan_bulan_lalu) : '-' }}
                            </td>
                            <td class="py-3 px-4 text-right font-mono font-semibold">
                                @if ($row->kunjungan_bulan_lalu === null)
                                    <span class="text-slate-400">Baseline</span>
                                @elseif ($diff > 0)
                                    <span class="text-emerald-700">+{{ number_format($diff) }} Pasien</span>
                                @elseif ($diff < 0)
                                    <span class="text-rose-700">{{ number_format($diff) }} Pasien</span>
                                @else
                                    <span class="text-slate-500">Tetap (0)</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right">
                                @if ($row->kunjungan_bulan_lalu === null)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-600">
                                        Data Awal
                                    </span>
                                @elseif ($row->persentase_pertumbuhan > 0)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 font-mono">
                                        ↑ +{{ $row->persentase_pertumbuhan }}%
                                    </span>
                                @elseif ($row->persentase_pertumbuhan < 0)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 font-mono">
                                        ↓ {{ $row->persentase_pertumbuhan }}%
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-600 font-mono">
                                        0.0%
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                Tidak ada data riwayat kunjungan rawat jalan untuk tahun {{ $selectedYear }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
