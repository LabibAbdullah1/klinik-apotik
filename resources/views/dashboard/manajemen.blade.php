@extends('layouts.app')

@section('title', 'Dashboard Eksekutif Analitik')
@section('page_title', 'Dashboard Analitik Eksekutif (Koneksi mysql_laporan)')

@section('content')
<div class="space-y-6">
    <!-- Privacy Compliance Banner (UU PDP No. 27/2022) -->
    <div class="bg-white p-5 rounded-3xl border border-rose-200/80 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-start space-x-3.5">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center flex-shrink-0 mt-0.5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
            </div>
            <div class="text-xs">
                <div class="flex items-center space-x-2">
                    <h4 class="font-bold text-rose-950 text-sm">Kepatuhan UU Pelindungan Data Pribadi (UU PDP No. 27/2022)</h4>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                        NIK Masked Verified
                    </span>
                </div>
                <p class="text-slate-600 mt-0.5">
                    Dashboard analitik dieksekusi melalui koneksi terisolasi <code class="font-mono text-rose-900 bg-rose-50 px-1 py-0.5 rounded">mysql_laporan</code> yang membaca view tersamarkan (<code class="font-mono text-rose-900 bg-rose-50 px-1 py-0.5 rounded">vw_pasien_laporan</code>). NIK pasien disamarkan menjadi <code class="font-mono font-bold text-slate-800">1471********0001</code>.
                </p>
            </div>
        </div>

        <div class="text-right flex-shrink-0">
            <span class="text-[10px] uppercase font-bold text-slate-400 block">Koneksi Database</span>
            <span class="font-mono font-bold text-xs text-rose-950">klinik_laporan @ 127.0.0.1</span>
        </div>
    </div>

    <!-- Quick Navigation to 4 Analytical Reports -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('laporan.diagnosa-icd') }}"
           class="p-5 bg-white rounded-3xl border border-rose-100 hover:border-rose-300 hover:shadow-md transition group">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-2xl bg-purple-50 text-purple-700 flex items-center justify-center font-bold group-hover:bg-purple-100 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                </div>
                <span class="text-xs text-slate-400 group-hover:text-rose-600 transition font-bold">Buka →</span>
            </div>
            <h4 class="text-xs font-bold text-rose-950 uppercase tracking-wider">Laporan 1: ICD-10 Bab</h4>
            <p class="text-xs text-slate-500 mt-1">10 diagnosa utama terbanyak per Bab ICD-10 (DENSE_RANK).</p>
        </a>

        <a href="{{ route('laporan.kunjungan-poli') }}"
           class="p-5 bg-white rounded-3xl border border-rose-100 hover:border-rose-300 hover:shadow-md transition group">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-2xl bg-blue-50 text-blue-700 flex items-center justify-center font-bold group-hover:bg-blue-100 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
                <span class="text-xs text-slate-400 group-hover:text-rose-600 transition font-bold">Buka →</span>
            </div>
            <h4 class="text-xs font-bold text-rose-950 uppercase tracking-wider">Laporan 2: Growth Poli</h4>
            <p class="text-xs text-slate-500 mt-1">Tren kunjungan bulanan & persentase MoM Growth (LAG).</p>
        </a>

        <a href="{{ route('laporan.dokter-ranking') }}"
           class="p-5 bg-white rounded-3xl border border-rose-100 hover:border-rose-300 hover:shadow-md transition group">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-2xl bg-amber-50 text-amber-700 flex items-center justify-center font-bold group-hover:bg-amber-100 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                    </svg>
                </div>
                <span class="text-xs text-slate-400 group-hover:text-rose-600 transition font-bold">Buka →</span>
            </div>
            <h4 class="text-xs font-bold text-rose-950 uppercase tracking-wider">Laporan 3: Ranking Dokter</h4>
            <p class="text-xs text-slate-500 mt-1">Peringkat produktivitas pasien dokter per poli (RANK).</p>
        </a>

        <a href="{{ route('laporan.obat-expiring-risk') }}"
           class="p-5 bg-white rounded-3xl border border-rose-100 hover:border-rose-300 hover:shadow-md transition group">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-2xl bg-red-50 text-red-700 flex items-center justify-center font-bold group-hover:bg-red-100 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <span class="text-xs text-slate-400 group-hover:text-rose-600 transition font-bold">Buka →</span>
            </div>
            <h4 class="text-xs font-bold text-rose-950 uppercase tracking-wider">Laporan 4: Risiko Aset ED</h4>
            <p class="text-xs text-slate-500 mt-1">Estimasi nilai rupiah batch obat berisiko ED &le; 60 hari.</p>
        </a>
    </div>

    <!-- Financial Risk & Inventory Overview Banner -->
    <div class="bg-gradient-to-r from-rose-900 to-rose-950 text-white p-6 rounded-3xl shadow-lg shadow-rose-950/20 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <div class="flex items-center space-x-2">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-400 text-amber-950 uppercase">
                    Inventori Farmasi Kritis
                </span>
                <span class="text-xs text-rose-200">Window ED &le; 60 Hari</span>
            </div>
            <h3 class="text-2xl font-bold font-mono text-white mt-2">
                Rp {{ number_format($obatRisk['total_nilai_risiko'], 0, ',', '.') }}
            </h3>
            <p class="text-xs text-rose-200 mt-1">
                Total estimasi nilai aset modal yang berisiko kedaluwarsa pada <strong>{{ $obatRisk['total_batch_kritis'] }} batch</strong> ({{ number_format($obatRisk['total_unit_kritis']) }} unit fisik).
            </p>
        </div>

        <a href="{{ route('laporan.obat-expiring-risk') }}"
           class="px-5 py-2.5 bg-rose-500 hover:bg-rose-400 text-white text-xs font-bold rounded-xl shadow-sm transition whitespace-nowrap self-start md:self-auto">
            Audit Detail Batch Risiko →
        </a>
    </div>

    <!-- Overview Tables Grid (Growth & Top Diagnoses) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Monthly Visits Growth Summary -->
        <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-rose-100">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center font-bold">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-rose-950 uppercase tracking-wider">Pertumbuhan Kunjungan (MoM Growth)</h3>
                </div>
                <a href="{{ route('laporan.kunjungan-poli') }}" class="text-xs text-rose-600 hover:text-rose-800 font-bold">
                    Lihat Semua →
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-rose-100 text-xs">
                    <thead>
                        <tr class="bg-rose-50/50 text-slate-600 font-semibold text-left">
                            <th class="py-2.5 px-3">Poli</th>
                            <th class="py-2.5 px-3">Bulan</th>
                            <th class="py-2.5 px-3 text-right">Kunjungan</th>
                            <th class="py-2.5 px-3 text-right">MoM Growth</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rose-50">
                        @forelse ($kunjunganGrowth as $row)
                            <tr class="hover:bg-rose-50/20 transition">
                                <td class="py-2.5 px-3 font-semibold text-rose-950">{{ $row->nama_poli }}</td>
                                <td class="py-2.5 px-3 font-mono text-slate-600">{{ $row->periode_bulan }}</td>
                                <td class="py-2.5 px-3 text-right font-mono font-bold text-slate-800">{{ number_format($row->jumlah_kunjungan) }}</td>
                                <td class="py-2.5 px-3 text-right">
                                    @if ($row->persentase_pertumbuhan > 0)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 font-mono">
                                            +{{ $row->persentase_pertumbuhan }}%
                                        </span>
                                    @elseif ($row->persentase_pertumbuhan < 0)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800 font-mono">
                                            {{ $row->persentase_pertumbuhan }}%
                                        </span>
                                    @else
                                        <span class="text-slate-400 font-mono">0.0%</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-slate-400">Belum ada riwayat kunjungan poli.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Top ICD-10 Diagnoses Summary -->
        <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-rose-100">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-bold">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-rose-950 uppercase tracking-wider">Top Diagnosa ICD-10 per Bab</h3>
                </div>
                <a href="{{ route('laporan.diagnosa-icd') }}" class="text-xs text-rose-600 hover:text-rose-800 font-bold">
                    Lihat Semua →
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-rose-100 text-xs">
                    <thead>
                        <tr class="bg-rose-50/50 text-slate-600 font-semibold text-left">
                            <th class="py-2.5 px-3">Rank</th>
                            <th class="py-2.5 px-3">Kode Bab</th>
                            <th class="py-2.5 px-3">Diagnosa Utama</th>
                            <th class="py-2.5 px-3 text-right">Kasus</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rose-50">
                        @forelse ($topDiagnosa as $d)
                            <tr class="hover:bg-rose-50/20 transition">
                                <td class="py-2.5 px-3">
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-lg font-bold text-xs bg-purple-100 text-purple-900 font-mono">
                                        #{{ $d->peringkat }}
                                    </span>
                                </td>
                                <td class="py-2.5 px-3 font-mono font-bold text-rose-950">{{ $d->kode_bab }}</td>
                                <td class="py-2.5 px-3">
                                    <span class="font-bold font-mono text-purple-950">{{ $d->kode_icd }}</span>
                                    <span class="text-slate-700 block text-[11px]">{{ $d->nama_penyakit }}</span>
                                </td>
                                <td class="py-2.5 px-3 text-right font-bold text-slate-900 font-mono">{{ number_format($d->total_kasus) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-slate-400">Belum ada data diagnosa rekam medis.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
