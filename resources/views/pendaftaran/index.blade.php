@extends('layouts.app')

@section('title', 'Loket Pendaftaran & Antrean')
@section('page_title', 'Loket Pendaftaran & Antrean Pasien')

@section('content')
<div class="space-y-6">
    <!-- Header & Action -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-rose-950">Loket Pendaftaran & Antrean Pasien</h2>
            <p class="text-xs text-slate-500">Pendaftaran rawat jalan poli dengan nomor antrean urut per jadwal per tanggal.</p>
        </div>
        <div class="flex items-center space-x-2">
            <a href="{{ route('antrean.display') }}" target="_blank"
               class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-xs font-semibold text-rose-800 bg-white border border-rose-200 hover:bg-rose-50 transition shadow-sm">
                <svg class="w-4 h-4 mr-1.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                Monitor TV Antrean
            </a>
            <a href="{{ route('pendaftaran.create') }}" 
               class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 shadow-sm shadow-rose-600/20 transition">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Pendaftaran Baru
            </a>
        </div>
    </div>

    <!-- Status Stats Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
        <div class="bg-white p-4 rounded-2xl border border-rose-100 shadow-sm text-center">
            <span class="text-[10px] font-bold text-slate-500 uppercase">Total Pendaftar</span>
            <div class="text-xl font-bold text-rose-950 mt-1">{{ $stats['total'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-rose-100 shadow-sm text-center">
            <span class="text-[10px] font-bold text-amber-600 uppercase">Menunggu Poli</span>
            <div class="text-xl font-bold text-amber-600 mt-1">{{ $stats['menunggu'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-rose-100 shadow-sm text-center">
            <span class="text-[10px] font-bold text-blue-600 uppercase">Sedang Diperiksa</span>
            <div class="text-xl font-bold text-blue-600 mt-1">{{ $stats['diperiksa'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-rose-100 shadow-sm text-center">
            <span class="text-[10px] font-bold text-emerald-600 uppercase">Pemeriksaan Selesai</span>
            <div class="text-xl font-bold text-emerald-600 mt-1">{{ $stats['selesai'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-rose-100 shadow-sm text-center col-span-2 sm:col-span-1">
            <span class="text-[10px] font-bold text-rose-700 uppercase">Batal / Tidak Hadir</span>
            <div class="text-xl font-bold text-rose-700 mt-1">{{ $stats['batal'] }}</div>
        </div>
    </div>

    <!-- Filters Bar -->
    <div class="bg-white p-4 rounded-3xl border border-rose-100 shadow-sm">
        <form method="GET" action="{{ route('pendaftaran.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Tanggal Kunjungan</label>
                <input type="date" name="tanggal" value="{{ $tanggal }}" 
                    class="w-full px-3 py-2 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 font-mono">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Filter Poli</label>
                <select name="poli_id" class="w-full px-3 py-2 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500">
                    <option value="">-- Seluruh Poli --</option>
                    @foreach ($polis as $p)
                        <option value="{{ $p->poli_id }}" {{ $poliId == $p->poli_id ? 'selected' : '' }}>
                            {{ $p->nama_poli }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Status Antrean</label>
                <select name="status" class="w-full px-3 py-2 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500">
                    <option value="">-- Seluruh Status --</option>
                    @foreach (['Menunggu', 'Diperiksa', 'Selesai', 'Batal', 'Batal_Otomatis'] as $st)
                        <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end space-x-2">
                <button type="submit" class="flex-1 py-2 px-4 rounded-xl text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 transition">
                    Terapkan Filter
                </button>
                <a href="{{ route('pendaftaran.index') }}" class="py-2 px-3 rounded-xl text-xs font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Queue Table -->
    <div class="bg-white rounded-3xl border border-rose-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-rose-100 text-xs">
                <thead>
                    <tr class="bg-rose-50/50 text-slate-600 font-semibold text-left">
                        <th class="py-3 px-4">No. Antre</th>
                        <th class="py-3 px-4">No. RM & Nama Pasien</th>
                        <th class="py-3 px-4">Poli & Dokter</th>
                        <th class="py-3 px-4">Keluhan Awal</th>
                        <th class="py-3 px-4">Waktu Daftar</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Aksi Operasional</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-50">
                    @forelse ($pendaftarans as $pd)
                        <tr class="hover:bg-rose-50/30 transition">
                            <td class="py-3 px-4">
                                <span class="w-9 h-9 rounded-xl bg-rose-600 text-white font-bold flex items-center justify-center text-sm shadow-sm">
                                    {{ $pd->nomor_antrean }}
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <a href="{{ route('pasien.show', $pd->pasien) }}" class="font-bold text-rose-950 text-sm hover:underline">
                                    {{ $pd->pasien->nama_pasien }}
                                </a>
                                <div class="font-mono text-[11px] text-rose-900 font-semibold">
                                    {{ $pd->pasien->no_rm }} (NIK: {{ $pd->pasien->nik }})
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-semibold text-slate-800">{{ $pd->jadwalPraktik->poli->nama_poli }}</div>
                                <div class="text-[11px] text-slate-500">{{ $pd->jadwalPraktik->dokter->nama_dokter }}</div>
                            </td>
                            <td class="py-3 px-4 text-slate-600 max-w-xs truncate">{{ $pd->keluhan_awal }}</td>
                            <td class="py-3 px-4 font-mono text-slate-500 whitespace-nowrap">
                                {{ $pd->waktu_daftar?->format('H:i:s') }} WIB
                                <div class="text-[10px] text-slate-400">Petugas: {{ $pd->petugas->nama_lengkap ?? 'Sistem' }}</div>
                            </td>
                            <td class="py-3 px-4">
                                @if ($pd->status_pendaftaran === 'Menunggu')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">
                                        Menunggu
                                    </span>
                                @elseif ($pd->status_pendaftaran === 'Diperiksa')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800 animate-pulse">
                                        Diperiksa
                                    </span>
                                @elseif ($pd->status_pendaftaran === 'Selesai')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                        Selesai
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">
                                        {{ $pd->status_pendaftaran }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right space-x-1 whitespace-nowrap">
                                <a href="{{ route('pendaftaran.tiket', $pd) }}" target="_blank"
                                   class="px-2.5 py-1.5 rounded-lg border border-rose-200 text-rose-800 hover:bg-rose-50 font-medium transition" title="Cetak Tiket">
                                    🎫 Tiket
                                </a>

                                @if ($pd->status_pendaftaran === 'Menunggu')
                                    <form method="POST" action="{{ route('pendaftaran.panggil', $pd) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 font-semibold border border-blue-200 transition">
                                            Panggil
                                        </button>
                                    </form>

                                    <form id="batal-form-{{ $pd->pendaftaran_id }}" method="POST" action="{{ route('pendaftaran.batal', $pd) }}" class="inline">
                                        @csrf
                                        <button type="button" 
                                            onclick="medicalConfirm('Batalkan Antrean', 'Yakin ingin membatalkan antrean nomor #{{ $pd->nomor_antrean }} atas nama {{ $pd->pasien->nama_pasien }}?', 'Ya, Batalkan').then((res) => { if (res.isConfirmed) document.getElementById('batal-form-{{ $pd->pendaftaran_id }}').submit(); })"
                                            class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 font-medium border border-rose-200 transition">
                                            Batal
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">Tidak ada data pendaftaran antrean untuk tanggal dan filter yang dipilih.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-rose-100">
            {{ $pendaftarans->links() }}
        </div>
    </div>
</div>
@endsection
