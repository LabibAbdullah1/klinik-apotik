@extends('layouts.app')

@section('title', 'Dashboard Administrator')
@section('page_title', 'Ringkasan Sistem Administrator')

@section('content')
<div class="space-y-6">
    <!-- Stat Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-rose-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Pengguna</p>
                <p class="text-2xl font-bold text-rose-950 mt-1">{{ $totalUsers }}</p>
                <p class="text-[11px] text-slate-500 mt-1">Multi-role RBAC aktif</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-rose-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Dokter Praktik</p>
                <p class="text-2xl font-bold text-rose-950 mt-1">{{ $totalDokter }}</p>
                <p class="text-[11px] text-emerald-600 mt-1 font-medium">{{ $totalPoli }} Poli Pelayanan</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-rose-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Database Pasien</p>
                <p class="text-2xl font-bold text-rose-950 mt-1">{{ number_format($totalPasien) }}</p>
                <p class="text-[11px] text-slate-500 mt-1">NIK 16 Digit Terverifikasi</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-rose-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Kunjungan Hari Ini</p>
                <p class="text-2xl font-bold text-rose-950 mt-1">{{ $antreanHariIni }}</p>
                <p class="text-[11px] text-emerald-600 font-medium mt-1">{{ $antreanSelesaiHariIni }} Pasien Selesai</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Active Schedules & Clinics -->
    <div class="bg-white rounded-3xl border border-rose-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-base font-bold text-rose-950">Jadwal Praktik & Kuota Harian Dokter</h3>
                <p class="text-xs text-slate-500">Kapasitas pelayanan klinik dijaga oleh batas kuota anti-race-condition.</p>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                ● Status Operasional Normal
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-rose-100 text-xs">
                <thead>
                    <tr class="bg-rose-50/50 text-slate-600 font-semibold text-left">
                        <th class="py-3 px-4">Poli Pelayanan</th>
                        <th class="py-3 px-4">Dokter Bertugas</th>
                        <th class="py-3 px-4">Hari Praktik</th>
                        <th class="py-3 px-4">Jam Praktik</th>
                        <th class="py-3 px-4">Kuota Harian</th>
                        <th class="py-3 px-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-50">
                    @forelse ($jadwalHariIni as $j)
                        <tr class="hover:bg-rose-50/30 transition">
                            <td class="py-3 px-4 font-semibold text-rose-950">{{ $j->poli->nama_poli }}</td>
                            <td class="py-3 px-4">{{ $j->dokter->nama_dokter }}</td>
                            <td class="py-3 px-4">{{ $j->hari_praktik }}</td>
                            <td class="py-3 px-4 font-mono">{{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }} WIB</td>
                            <td class="py-3 px-4">
                                <span class="font-bold text-rose-950">{{ $j->kuota_harian }}</span> Pasien/Hari
                            </td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-emerald-100 text-emerald-800">
                                    {{ $j->status_jadwal }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-4 text-center text-slate-400">Belum ada jadwal praktik terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Audit Log Activities (Partitioned Table) -->
    <div class="bg-white rounded-3xl border border-rose-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-base font-bold text-rose-950">Log Audit Sistem Terpartisi (Tabel audit_log_aktivitas)</h3>
                <p class="text-xs text-slate-500">Mencatat mutasi batch obat, penyerahan resep, dan pembatalan otomatis akhir hari.</p>
            </div>
            <span class="text-xs text-slate-400">10 Entri Terbaru</span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-rose-100 text-xs">
                <thead>
                    <tr class="bg-rose-50/50 text-slate-600 font-semibold text-left">
                        <th class="py-3 px-4">Waktu</th>
                        <th class="py-3 px-4">Tabel</th>
                        <th class="py-3 px-4">Aksi</th>
                        <th class="py-3 px-4">Pelaku / User DB</th>
                        <th class="py-3 px-4">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-50">
                    @forelse ($recentLogs as $log)
                        <tr class="hover:bg-rose-50/30 transition">
                            <td class="py-3 px-4 font-mono text-slate-500 whitespace-nowrap">{{ $log->waktu_log?->format('d/m/Y H:i:s') }}</td>
                            <td class="py-3 px-4 font-semibold text-slate-700">{{ $log->nama_tabel }}</td>
                            <td class="py-3 px-4">
                                @if ($log->aksi === 'INSERT')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">INSERT</span>
                                @elseif ($log->aksi === 'UPDATE')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-blue-100 text-blue-800">UPDATE</span>
                                @elseif ($log->aksi === 'BLOCKED_ATTEMPT')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800">BLOCKED</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-800">{{ $log->aksi }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-slate-600 font-mono text-[11px]">{{ $log->user_db }}</td>
                            <td class="py-3 px-4 text-slate-700 max-w-md truncate">{{ $log->keterangan }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 text-center text-slate-400">Belum ada riwayat audit log.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
