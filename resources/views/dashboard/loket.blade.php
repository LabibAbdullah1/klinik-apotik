@extends('layouts.app')

@section('title', 'Loket Pendaftaran & Antrean')
@section('page_title', 'Loket Pendaftaran & Antrean Pasien')

@section('content')
<div class="space-y-6">
    <!-- Quick Statistics -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-rose-100 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Pendaftar</span>
                <div class="text-2xl font-bold text-rose-950 mt-1">{{ $stats['total_daftar'] }}</div>
                <span class="text-[11px] text-slate-500">Hari Ini (WIB)</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                </svg>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-rose-100 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-amber-600 uppercase tracking-wider">Menunggu Poli</span>
                <div class="text-2xl font-bold text-amber-600 mt-1">{{ $stats['menunggu'] }}</div>
                <span class="text-[11px] text-slate-500">Antrean ruang tunggu</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-rose-100 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-blue-600 uppercase tracking-wider">Sedang Diperiksa</span>
                <div class="text-2xl font-bold text-blue-600 mt-1">{{ $stats['diperiksa'] }}</div>
                <span class="text-[11px] text-slate-500">Di dalam bilik dokter</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                </svg>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-rose-100 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-emerald-600 uppercase tracking-wider">Selesai Berobat</span>
                <div class="text-2xl font-bold text-emerald-600 mt-1">{{ $stats['selesai'] }}</div>
                <span class="text-[11px] text-slate-500">RME & resep tuntas</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Live Quota Cards per Poli -->
    <div>
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-sm font-bold text-rose-950 uppercase tracking-wider">Ketersediaan Kuota Praktik Hari Ini</h3>
            <span class="text-xs text-rose-800 font-medium">Proteksi Kuota Anti-Race Condition</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach ($jadwalAktif as $jadwal)
                <div class="bg-white p-5 rounded-3xl border border-rose-100 shadow-sm">
                    <div class="flex justify-between items-start">
                        <div>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800 mb-1">
                                {{ $jadwal->poli->kode_poli }}
                            </span>
                            <h4 class="font-bold text-sm text-rose-950">{{ $jadwal->poli->nama_poli }}</h4>
                            <p class="text-xs text-slate-500 mt-0.5">{{ $jadwal->dokter->nama_dokter }}</p>
                        </div>
                        <div class="text-right">
                            <span class="text-2xl font-black {{ $jadwal->sisa_kuota > 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $jadwal->sisa_kuota }}
                            </span>
                            <div class="text-[10px] text-slate-400">Sisa Kuota</div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-rose-50 flex items-center justify-between text-xs text-slate-600">
                        <span>Jam: <strong class="font-mono text-slate-800">{{ substr($jadwal->jam_mulai, 0, 5) }}-{{ substr($jadwal->jam_selesai, 0, 5) }}</strong></span>
                        <span>Terdaftar: <strong class="text-rose-950">{{ $jadwal->terdaftar_count }}/{{ $jadwal->kuota_harian }}</strong></span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Active Queue Table -->
    <div class="bg-white rounded-3xl border border-rose-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-base font-bold text-rose-950">Daftar Antrean Pasien Hari Ini</h3>
                <p class="text-xs text-slate-500">Urutan antrean per jadwal praktik dokter.</p>
            </div>
            <span class="text-xs text-slate-400">20 Antrean Teratas</span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-rose-100 text-xs">
                <thead>
                    <tr class="bg-rose-50/50 text-slate-600 font-semibold text-left">
                        <th class="py-3 px-4">No. Antre</th>
                        <th class="py-3 px-4">No. RM</th>
                        <th class="py-3 px-4">Nama Pasien</th>
                        <th class="py-3 px-4">Tujuan Poli / Dokter</th>
                        <th class="py-3 px-4">Keluhan Awal</th>
                        <th class="py-3 px-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-50">
                    @forelse ($antreanHariIni as $a)
                        <tr class="hover:bg-rose-50/30 transition">
                            <td class="py-3 px-4">
                                <span class="w-8 h-8 rounded-xl bg-rose-600 text-white font-bold flex items-center justify-center text-sm shadow-sm">
                                    {{ $a->nomor_antrean }}
                                </span>
                            </td>
                            <td class="py-3 px-4 font-mono font-semibold text-rose-900">{{ $a->pasien->no_rm }}</td>
                            <td class="py-3 px-4 font-semibold text-rose-950">{{ $a->pasien->nama_pasien }}</td>
                            <td class="py-3 px-4">
                                <div class="font-medium text-slate-800">{{ $a->jadwalPraktik->poli->nama_poli }}</div>
                                <div class="text-[11px] text-slate-500">{{ $a->jadwalPraktik->dokter->nama_dokter }}</div>
                            </td>
                            <td class="py-3 px-4 text-slate-600 max-w-xs truncate">{{ $a->keluhan_awal }}</td>
                            <td class="py-3 px-4">
                                @if ($a->status_pendaftaran === 'Menunggu')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">
                                        Menunggu
                                    </span>
                                @elseif ($a->status_pendaftaran === 'Diperiksa')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-blue-100 text-blue-800">
                                        Diperiksa
                                    </span>
                                @elseif ($a->status_pendaftaran === 'Selesai')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800">
                                        Selesai
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-100 text-rose-800">
                                        {{ $a->status_pendaftaran }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-slate-400">Belum ada pasien terdaftar untuk hari ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
