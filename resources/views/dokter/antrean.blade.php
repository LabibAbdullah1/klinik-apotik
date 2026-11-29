@extends('layouts.app')

@section('title', 'Antrean Pemeriksaan Pasien Poli')
@section('page_title', 'Antrean Pemeriksaan Klinis (Poli)')

@section('content')
<div class="space-y-6">
    <!-- Header & Filter Bar -->
    <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-rose-950">Daftar Antrean Pasien Hari Ini</h2>
            <p class="text-xs text-slate-500">
                Pilih pasien dari antrean untuk memulai pemeriksaan SOAP dan pencatatan RME.
            </p>
        </div>

        <form method="GET" action="{{ route('poli.antrean') }}" class="flex flex-wrap items-center gap-3">
            <div>
                <label for="tanggal" class="sr-only">Tanggal Kunjungan</label>
                <input type="date" id="tanggal" name="tanggal" value="{{ $tanggal }}"
                       class="px-3.5 py-2 text-xs font-semibold rounded-xl border border-rose-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white">
            </div>

            @if (auth()->user()->isAdmin())
                <div>
                    <label for="poli_id" class="sr-only">Filter Poli</label>
                    <select id="poli_id" name="poli_id" class="px-3.5 py-2 text-xs font-semibold rounded-xl border border-rose-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white">
                        <option value="">-- Semua Poli --</option>
                        @foreach ($daftarPoli as $p)
                            <option value="{{ $p->poli_id }}" {{ (string) $poliId === (string) $p->poli_id ? 'selected' : '' }}>
                                {{ $p->nama_poli }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-sm shadow-rose-600/20 transition">
                Terapkan Filter
            </button>

            @if ($tanggal !== now()->toDateString() || $poliId)
                <a href="{{ route('poli.antrean') }}" class="px-3 py-2 bg-rose-50 hover:bg-rose-100 text-rose-900 text-xs font-semibold rounded-xl border border-rose-200 transition">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Antrean Status Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-amber-50/70 border border-amber-200 p-5 rounded-2xl flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-amber-800">Menunggu Panggilan</span>
                <div class="text-2xl font-bold text-amber-950 mt-1">
                    {{ $antreanList->where('status_pendaftaran', 'Menunggu')->count() }}
                </div>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-200/60 text-amber-900 flex items-center justify-center text-xl font-bold">
                ⏳
            </div>
        </div>

        <div class="bg-blue-50/70 border border-blue-200 p-5 rounded-2xl flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-blue-800">Sedang Diperiksa</span>
                <div class="text-2xl font-bold text-blue-950 mt-1">
                    {{ $antreanList->where('status_pendaftaran', 'Diperiksa')->count() }}
                </div>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-200/60 text-blue-900 flex items-center justify-center text-xl font-bold">
                🩺
            </div>
        </div>

        <div class="bg-emerald-50/70 border border-emerald-200 p-5 rounded-2xl flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-emerald-800">Selesai Diperiksa</span>
                <div class="text-2xl font-bold text-emerald-950 mt-1">
                    {{ $selesaiList->count() }}
                </div>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-200/60 text-emerald-900 flex items-center justify-center text-xl font-bold">
                ✅
            </div>
        </div>
    </div>

    <!-- Antrean Aktif Table -->
    <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-base font-bold text-rose-950">Antrean Aktif Poli (Menunggu & Diperiksa)</h3>
                <p class="text-xs text-slate-500">Pasien yang telah terdaftar di loket untuk sesi praktik hari ini.</p>
            </div>
            <span class="text-xs font-bold px-3 py-1 bg-rose-50 text-rose-900 rounded-full border border-rose-200">
                Total: {{ $antreanList->count() }} Pasien
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-rose-100 text-xs">
                <thead>
                    <tr class="bg-rose-50/60 text-slate-700 font-semibold text-left">
                        <th class="py-3 px-4">No. Antrean</th>
                        <th class="py-3 px-4">No. RM</th>
                        <th class="py-3 px-4">Nama Pasien</th>
                        <th class="py-3 px-4">Usia / Gender</th>
                        <th class="py-3 px-4">Poli / Dokter</th>
                        <th class="py-3 px-4">Keluhan Awal</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Aksi Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-50">
                    @forelse ($antreanList as $antrean)
                        <tr class="hover:bg-rose-50/30 transition {{ $antrean->status_pendaftaran === 'Diperiksa' ? 'bg-blue-50/40' : '' }}">
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg font-bold text-sm {{ $antrean->status_pendaftaran === 'Diperiksa' ? 'bg-blue-600 text-white' : 'bg-rose-100 text-rose-950' }}">
                                    {{ $antrean->nomor_antrean }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 font-mono font-semibold text-rose-900">{{ $antrean->pasien->no_rm }}</td>
                            <td class="py-3.5 px-4 font-semibold text-slate-900">
                                <div>{{ $antrean->pasien->nama_pasien }}</div>
                                @if ($antrean->pasien->riwayat_alergi)
                                    <span class="inline-block mt-0.5 px-1.5 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-200">
                                        ⚠️ Alergi: {{ $antrean->pasien->riwayat_alergi }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">
                                {{ $antrean->pasien->usia_tahun }} Thn ({{ $antrean->pasien->jenis_kelamin }})
                            </td>
                            <td class="py-3.5 px-4 text-slate-700">
                                <div class="font-medium text-rose-950">{{ $antrean->jadwalPraktik->poli->nama_poli }}</div>
                                <div class="text-[11px] text-slate-500">{{ $antrean->jadwalPraktik->dokter->nama_dokter }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 max-w-xs">
                                <span class="italic text-slate-700">"{{ $antrean->keluhan_awal }}"</span>
                            </td>
                            <td class="py-3.5 px-4">
                                @if ($antrean->status_pendaftaran === 'Diperiksa')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800 animate-pulse border border-blue-200">
                                        🩺 Sedang Diperiksa
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                        ⏳ Menunggu
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right space-x-1.5 whitespace-nowrap">
                                @if ($antrean->status_pendaftaran === 'Menunggu')
                                    <form action="{{ route('poli.mulai', $antrean) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                                class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-sm transition">
                                            Panggil & Periksa
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('poli.periksa', $antrean) }}"
                                       class="px-3.5 py-1.5 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-lg shadow-sm shadow-rose-600/20 transition">
                                        Lanjut SOAP →
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-400">
                                <svg class="w-12 h-12 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Tidak ada antrean pasien yang sedang menunggu di poli saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pasien Selesai Table -->
    @if ($selesaiList->isNotEmpty())
        <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-base font-bold text-rose-950">Pasien Selesai Diperiksa Hari Ini</h3>
                    <p class="text-xs text-slate-500">Rekam Medis Elektronik (RME) telah tersimpan permanen.</p>
                </div>
                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200">
                    {{ $selesaiList->count() }} Pasien
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-rose-100 text-xs">
                    <thead>
                        <tr class="bg-rose-50/40 text-slate-700 font-semibold text-left">
                            <th class="py-2.5 px-3">No. Antrean</th>
                            <th class="py-2.5 px-3">No. RM</th>
                            <th class="py-2.5 px-3">Nama Pasien</th>
                            <th class="py-2.5 px-3">Dokter Pemeriksa</th>
                            <th class="py-2.5 px-3">Diagnosa Utama</th>
                            <th class="py-2.5 px-3 text-right">Resume Medis</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rose-50">
                        @foreach ($selesaiList as $selesai)
                            <tr class="hover:bg-rose-50/20 transition">
                                <td class="py-2.5 px-3 font-bold text-rose-950">#{{ $selesai->nomor_antrean }}</td>
                                <td class="py-2.5 px-3 font-mono font-semibold text-rose-900">{{ $selesai->pasien->no_rm }}</td>
                                <td class="py-2.5 px-3 font-semibold text-slate-900">{{ $selesai->pasien->nama_pasien }}</td>
                                <td class="py-2.5 px-3 text-slate-600">{{ $selesai->jadwalPraktik->dokter->nama_dokter }}</td>
                                <td class="py-2.5 px-3">
                                    @if ($selesai->rekamMedis?->diagnosaUtama)
                                        <span class="font-bold text-rose-950 font-mono">{{ $selesai->rekamMedis->diagnosaUtama->icd->kode_icd }}</span> — {{ $selesai->rekamMedis->diagnosaUtama->icd->nama_penyakit }}
                                    @else
                                        <span class="text-slate-400 italic">-</span>
                                    @endif
                                </td>
                                <td class="py-2.5 px-3 text-right">
                                    @if ($selesai->rekamMedis)
                                        <a href="{{ route('rekam-medis.show', $selesai->rekamMedis) }}"
                                           class="px-2.5 py-1 rounded-lg text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 transition">
                                            Lihat Resume Klinis →
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
