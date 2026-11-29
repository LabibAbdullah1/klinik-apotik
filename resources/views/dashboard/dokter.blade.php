@extends('layouts.app')

@section('title', 'Ruang Praktik Dokter')
@section('page_title', 'Ruang Praktik & Pemeriksaan Klinis (RME)')

@section('content')
<div class="space-y-6">
    <!-- Doctor Profile Bar -->
    <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex items-center space-x-4">
            <div class="w-14 h-14 rounded-2xl bg-rose-600 text-white flex items-center justify-center font-bold text-xl shadow-md shadow-rose-600/20">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
            </div>
            <div>
                <h2 class="text-lg font-bold text-rose-950">{{ $dokter->nama_dokter ?? auth()->user()->nama_lengkap }}</h2>
                <p class="text-xs text-slate-500">
                    Spesialisasi: <strong class="text-rose-900">{{ $dokter->spesialisasi ?? 'Dokter Umum' }}</strong> | 
                    SIP: <span class="font-mono text-slate-600">{{ $dokter->no_sip ?? '-' }}</span>
                </p>
            </div>
        </div>

        <div class="flex items-center space-x-3">
            <div class="px-4 py-2 rounded-2xl bg-rose-50 border border-rose-100 text-center">
                <span class="text-[10px] uppercase font-bold text-slate-500">Selesai Hari Ini</span>
                <div class="text-lg font-bold text-rose-950">{{ $totalSelesaiHariIni }} Pasien</div>
            </div>
            <div class="px-4 py-2 rounded-2xl bg-amber-50 border border-amber-200 text-center">
                <span class="text-[10px] uppercase font-bold text-amber-700">Antrean Menunggu</span>
                <div class="text-lg font-bold text-amber-700">{{ $antreanMenunggu->count() }} Pasien</div>
            </div>
        </div>
    </div>

    <!-- Active Consultation & Waiting List Split -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Active Patient Being Examined -->
        <div class="lg:col-span-1 bg-white p-6 rounded-3xl border border-rose-100 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-3 border-b border-rose-100">
                    <h3 class="text-sm font-bold text-rose-950 uppercase tracking-wider">Pasien Sedang Diperiksa</h3>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800 animate-pulse">
                        Bilik Aktif
                    </span>
                </div>

                @if ($antreanDiperiksa)
                    <div class="mt-4 space-y-3">
                        <div class="flex items-center space-x-3">
                            <span class="w-10 h-10 rounded-xl bg-blue-600 text-white font-bold flex items-center justify-center text-base shadow-sm">
                                {{ $antreanDiperiksa->nomor_antrean }}
                            </span>
                            <div>
                                <h4 class="text-base font-bold text-rose-950">{{ $antreanDiperiksa->pasien->nama_pasien }}</h4>
                                <span class="text-xs font-mono font-semibold text-rose-900">{{ $antreanDiperiksa->pasien->no_rm }}</span>
                            </div>
                        </div>

                        <div class="p-3.5 bg-rose-50/50 rounded-2xl border border-rose-100 text-xs space-y-1.5 text-slate-700">
                            <div>Usia / Gender: <strong>{{ $antreanDiperiksa->pasien->usia_tahun }} Thn / {{ $antreanDiperiksa->pasien->jenis_kelamin === 'L' ? 'Laki-Laki' : 'Perempuan' }}</strong></div>
                            <div>Alergi: <strong class="text-rose-700">{{ $antreanDiperiksa->pasien->riwayat_alergi ?: 'Tidak ada catatan alergi' }}</strong></div>
                            <div>Keluhan: <em>"{{ $antreanDiperiksa->keluhan_awal }}"</em></div>
                        </div>
                    </div>
                @else
                    <div class="py-12 text-center text-slate-400 text-xs">
                        <svg class="w-12 h-12 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        Belum ada pasien yang dipanggil ke dalam bilik pemeriksaan.
                    </div>
                @endif
            </div>

            <div class="mt-6 pt-4 border-t border-rose-100">
                @if ($antreanDiperiksa)
                    <a href="{{ route('poli.periksa', $antreanDiperiksa) }}" 
                       class="block w-full text-center py-2.5 px-4 rounded-xl text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 shadow-md shadow-rose-600/20 transition">
                        Buka Rekam Medis (RME) →
                    </a>
                @else
                    <a href="{{ route('poli.antrean') }}" 
                       class="block w-full text-center py-2.5 px-4 rounded-xl text-xs font-bold text-rose-900 bg-rose-100 hover:bg-rose-200 transition">
                        Lihat Antrean Pasien
                    </a>
                @endif
            </div>
        </div>

        <!-- Waiting Queue List -->
        <div class="lg:col-span-2 bg-white p-6 rounded-3xl border border-rose-100 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-base font-bold text-rose-950">Antrean Pasien Menunggu Pemeriksaan</h3>
                    <p class="text-xs text-slate-500">Pasien yang telah mendaftar di loket poli.</p>
                </div>
                <span class="text-xs font-semibold text-rose-800">{{ $antreanMenunggu->count() }} Menunggu</span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-rose-100 text-xs">
                    <thead>
                        <tr class="bg-rose-50/50 text-slate-600 font-semibold text-left">
                            <th class="py-2.5 px-3">No</th>
                            <th class="py-2.5 px-3">No. RM</th>
                            <th class="py-2.5 px-3">Nama Pasien</th>
                            <th class="py-2.5 px-3">Usia/Kelamin</th>
                            <th class="py-2.5 px-3">Keluhan</th>
                            <th class="py-2.5 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rose-50">
                        @forelse ($antreanMenunggu as $m)
                            <tr class="hover:bg-rose-50/30 transition">
                                <td class="py-2.5 px-3 font-bold text-rose-950">#{{ $m->nomor_antrean }}</td>
                                <td class="py-2.5 px-3 font-mono text-rose-900 font-semibold">{{ $m->pasien->no_rm }}</td>
                                <td class="py-2.5 px-3 font-semibold text-slate-800">{{ $m->pasien->nama_pasien }}</td>
                                <td class="py-2.5 px-3 text-slate-600">{{ $m->pasien->usia_tahun }} Thn ({{ $m->pasien->jenis_kelamin }})</td>
                                <td class="py-2.5 px-3 text-slate-600 max-w-xs truncate">{{ $m->keluhan_awal }}</td>
                                <td class="py-2.5 px-3 text-right">
                                    <form action="{{ route('poli.mulai', $m) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                            class="px-3 py-1 rounded-lg text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 transition">
                                            Panggil Pasien
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-400">Tidak ada antrean menunggu untuk jadwal dokter saat ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Medical Examination History (Immutable PMK 24/2022) -->
    <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-base font-bold text-rose-950">Riwayat Pemeriksaan Pasien Terakhir</h3>
                <p class="text-xs text-slate-500">Dilindungi aturan kekekalan rekam medis PMK No. 24 Tahun 2022 (Append-Only).</p>
            </div>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                🔒 Immutable Record
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-rose-100 text-xs">
                <thead>
                    <tr class="bg-rose-50/50 text-slate-600 font-semibold text-left">
                        <th class="py-2.5 px-3">Waktu Periksa</th>
                        <th class="py-2.5 px-3">No. RM</th>
                        <th class="py-2.5 px-3">Nama Pasien</th>
                        <th class="py-2.5 px-3">Tanda Vital (TD / Suhu / Nadi)</th>
                        <th class="py-2.5 px-3">Diagnosa Utama ICD-10</th>
                        <th class="py-2.5 px-3">Status</th>
                        <th class="py-2.5 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-50">
                    @forelse ($riwayatPemeriksaan as $rm)
                        <tr class="hover:bg-rose-50/30 transition">
                            <td class="py-2.5 px-3 font-mono text-slate-500">{{ $rm->waktu_periksa?->format('d/m/Y H:i') }}</td>
                            <td class="py-2.5 px-3 font-mono font-semibold text-rose-900">{{ $rm->pendaftaran->pasien->no_rm }}</td>
                            <td class="py-2.5 px-3 font-semibold text-slate-800">{{ $rm->pendaftaran->pasien->nama_pasien }}</td>
                            <td class="py-2.5 px-3 font-mono text-slate-700">{{ $rm->tekanan_darah }} | {{ $rm->suhu_tubuh }}°C | {{ $rm->nadi }} bpm</td>
                            <td class="py-2.5 px-3">
                                <span class="font-bold text-rose-950 font-mono">{{ $rm->diagnosaUtama->icd->kode_icd ?? '-' }}</span> — {{ $rm->diagnosaUtama->icd->nama_penyakit ?? 'Belum ada diagnosa' }}
                            </td>
                            <td class="py-2.5 px-3">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                    Tersimpan Permanen
                                </span>
                            </td>
                            <td class="py-2.5 px-3 text-right">
                                <a href="{{ route('rekam-medis.show', $rm) }}" 
                                   class="px-2.5 py-1 rounded-lg text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 transition">
                                    Lihat RME →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-slate-400">Belum ada riwayat pemeriksaan klinis.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
