@extends('layouts.app')

@section('title', 'Laporan Peringkat Kinerja Dokter di Setiap Poli')
@section('page_title', 'Laporan Analitik: Peringkat Produktivitas Dokter')

@section('content')
<div class="space-y-6">
    <!-- Header & Action Bar -->
    <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex items-center space-x-3">
                <h2 class="text-lg font-bold text-rose-950">Peringkat Dokter berdasarkan Beban Pelayanan Pasien</h2>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                    Window Function RANK & DENSE_RANK
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">
                Mengukur total pasien yang telah selesai diperiksa dan dicatat pada RME oleh masing-masing dokter di setiap poli.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('laporan.export', ['type' => 'dokter_ranking', 'poli_id' => $selectedPoliId]) }}"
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

    <!-- Filter Poli -->
    <div class="bg-white p-5 rounded-2xl border border-rose-100 shadow-sm flex items-center justify-between">
        <form method="GET" action="{{ route('laporan.dokter-ranking') }}" class="flex items-center gap-3 text-xs">
            <span class="font-semibold text-slate-700">Filter Poli:</span>
            <select name="poli_id" onchange="this.form.submit()"
                    class="px-3.5 py-1.5 rounded-xl border border-rose-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white font-semibold">
                <option value="">-- Semua Poli Pelayanan --</option>
                @foreach ($daftarPoli as $p)
                    <option value="{{ $p->poli_id }}" {{ (string) $selectedPoliId === (string) $p->poli_id ? 'selected' : '' }}>
                        {{ $p->nama_poli }}
                    </option>
                @endforeach
            </select>
        </form>

        <span class="text-xs text-slate-500">
            Total Dokter: <strong class="text-rose-950">{{ count($rankings) }} Dokter Berpraktik</strong>
        </span>
    </div>

    <!-- Dokter Leaderboard Table -->
    <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-rose-100 text-xs">
                <thead>
                    <tr class="bg-rose-50/60 text-slate-700 font-semibold text-left">
                        <th class="py-3 px-4 w-24">Peringkat Poli</th>
                        <th class="py-3 px-4 w-28">Peringkat Global</th>
                        <th class="py-3 px-4">Nama Dokter</th>
                        <th class="py-3 px-4">Poli Pelayanan</th>
                        <th class="py-3 px-4">Spesialisasi</th>
                        <th class="py-3 px-4 text-right">Total Pasien Diperiksa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-50">
                    @forelse ($rankings as $row)
                        <tr class="hover:bg-rose-50/20 transition">
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg font-bold text-xs {{ $row->peringkat_poli == 1 ? 'bg-amber-100 text-amber-900 border border-amber-300 ring-2 ring-amber-400' : 'bg-slate-100 text-slate-700' }} font-mono">
                                    #{{ $row->peringkat_poli }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 font-mono font-semibold text-slate-500">
                                Global #{{ $row->peringkat_klinik_global }}
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900 text-sm">{{ $row->nama_dokter }}</div>
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-rose-950">
                                {{ $row->nama_poli }}
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">
                                {{ $row->spesialisasi ?: 'Dokter Umum' }}
                            </td>
                            <td class="py-3.5 px-4 text-right font-mono font-bold text-base text-rose-950">
                                {{ number_format($row->total_pasien_diperiksa) }} <span class="text-xs text-slate-500 font-normal">Pasien</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                Tidak ada data dokter atau pemeriksaan klinis yang tercatat untuk filter poli ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
