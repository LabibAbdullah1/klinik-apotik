@extends('layouts.app')

@section('title', 'Laporan Analitik Eksekutif')
@section('page_title', 'Dashboard Laporan & Analitik Eksekutif (NIK Masked)')

@section('content')
<div class="space-y-6">
    <!-- Privacy Compliance Banner (UU PDP No. 27/2022) -->
    <div class="bg-white p-5 rounded-3xl border border-rose-200/80 shadow-sm flex items-start space-x-4">
        <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center flex-shrink-0 mt-0.5">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
            </svg>
        </div>
        <div class="flex-1 text-xs">
            <h4 class="font-bold text-rose-950 text-sm">Kepatuhan UU Pelindungan Data Pribadi (UU No. 27/2022)</h4>
            <p class="text-slate-600 mt-0.5">
                Lapisan akses pengguna Manajemen menggunakan koneksi khusus <code class="font-mono text-rose-900 bg-rose-50 px-1 py-0.5 rounded">mysql_laporan</code> yang membaca view tersamarkan (<code class="font-mono text-rose-900 bg-rose-50 px-1 py-0.5 rounded">vw_pasien_laporan</code>). Seluruh NIK pasien disamarkan otomatis menjadi format <code class="font-mono font-bold text-slate-800">1471********0001</code>.
            </p>
        </div>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 uppercase tracking-wider">
            Masking Terverifikasi
        </span>
    </div>

    <!-- Analytical Overview Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Visits per Clinic Summary -->
        <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm">
            <div class="flex items-center justify-between pb-3 border-b border-rose-100 mb-4">
                <h3 class="text-sm font-bold text-rose-950 uppercase tracking-wider">Distribusi Kunjungan per Poli</h3>
                <span class="text-xs text-slate-400">Total Akumulasi</span>
            </div>

            <div class="space-y-3">
                @forelse ($kunjunganPerPoli as $k)
                    <div class="p-3 bg-rose-50/40 rounded-2xl flex items-center justify-between">
                        <span class="text-xs font-semibold text-rose-950">{{ $k->nama_poli }}</span>
                        <div class="flex items-center space-x-2">
                            <span class="text-sm font-bold text-rose-900">{{ number_format($k->total_kunjungan) }}</span>
                            <span class="text-[11px] text-slate-500">Pasien</span>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 text-center py-4">Belum ada data kunjungan tercatat.</p>
                @endforelse
            </div>
        </div>

        <!-- Top ICD-10 Diagnoses Summary -->
        <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm">
            <div class="flex items-center justify-between pb-3 border-b border-rose-100 mb-4">
                <h3 class="text-sm font-bold text-rose-950 uppercase tracking-wider">Top Diagnosa ICD-10 Utama</h3>
                <span class="text-xs text-slate-400">Surveilans Penyakit</span>
            </div>

            <div class="space-y-2.5">
                @forelse ($diagnosaTerbanyak as $index => $d)
                    <div class="flex items-center justify-between text-xs py-1.5 border-b border-rose-50 last:border-none">
                        <div class="flex items-center space-x-2">
                            <span class="w-5 h-5 rounded-full bg-rose-100 text-rose-800 text-[10px] font-bold flex items-center justify-center">
                                {{ $index + 1 }}
                            </span>
                            <span class="font-mono font-bold text-rose-950">{{ $d->kode_diagnosa_utama }}</span>
                            <span class="text-slate-700 truncate max-w-xs">{{ $d->diagnosa_utama }}</span>
                        </div>
                        <span class="font-bold text-slate-900">{{ $d->total_kasus }} Kasus</span>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 text-center py-4">Belum ada data diagnosa tersimpan.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recent Clinical Visits (Masked NIK View) -->
    <div class="bg-white rounded-3xl border border-rose-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-base font-bold text-rose-950">Aktivitas Kunjungan Klinis Pasien (Sumber: vw_laporan_kunjungan_klinis)</h3>
                <p class="text-xs text-slate-500">Kueri dieksekusi melalui koneksi khusus <code class="font-mono text-rose-800">mysql_laporan</code>.</p>
            </div>
            <span class="text-xs text-slate-400">10 Data Terbaru</span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-rose-100 text-xs">
                <thead>
                    <tr class="bg-rose-50/50 text-slate-600 font-semibold text-left">
                        <th class="py-3 px-4">Tanggal Kunjungan</th>
                        <th class="py-3 px-4">No. RM</th>
                        <th class="py-3 px-4">NIK (Disamarkan)</th>
                        <th class="py-3 px-4">Nama Pasien</th>
                        <th class="py-3 px-4">Poli Pelayanan</th>
                        <th class="py-3 px-4">Dokter</th>
                        <th class="py-3 px-4">Diagnosa Utama</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-50">
                    @forelse ($recentKunjunganMasked as $km)
                        <tr class="hover:bg-rose-50/30 transition">
                            <td class="py-3 px-4 font-mono text-slate-600">{{ $km->tanggal_kunjungan }}</td>
                            <td class="py-3 px-4 font-mono font-semibold text-rose-900">{{ $km->no_rm }}</td>
                            <td class="py-3 px-4 font-mono font-bold text-slate-800 bg-rose-50/50 rounded">
                                {{ $km->nik_tersamar }}
                            </td>
                            <td class="py-3 px-4 font-semibold text-slate-800">{{ $km->nama_pasien }} ({{ $km->usia_tahun }} Thn)</td>
                            <td class="py-3 px-4">{{ $km->nama_poli }}</td>
                            <td class="py-3 px-4">{{ $km->nama_dokter }}</td>
                            <td class="py-3 px-4">
                                <span class="font-bold text-rose-950 font-mono">{{ $km->kode_diagnosa_utama ?? '-' }}</span> — {{ $km->diagnosa_utama ?? 'Belum ada diagnosa' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-6 text-center text-slate-400">Belum ada catatan kunjungan klinis yang dapat ditampilkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
