@extends('layouts.app')

@section('title', 'Instalasi Farmasi & Apotek')
@section('page_title', 'Instalasi Farmasi & Manajemen Batch FEFO')

@section('content')
<div class="space-y-6">
    <!-- Pharmacy Metrics Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-rose-100 shadow-sm">
            <span class="text-xs font-semibold text-rose-600 uppercase tracking-wider">Resep Menunggu</span>
            <div class="text-2xl font-bold text-rose-600 mt-1">{{ $stats['resep_menunggu'] }}</div>
            <span class="text-[11px] text-slate-500">Antrean telaah obat</span>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-rose-100 shadow-sm">
            <span class="text-xs font-semibold text-emerald-600 uppercase tracking-wider">Diserahkan Hari Ini</span>
            <div class="text-2xl font-bold text-emerald-600 mt-1">{{ $stats['resep_selesai'] }}</div>
            <span class="text-[11px] text-slate-500">FEFO Multi-Batch valid</span>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-rose-100 shadow-sm">
            <span class="text-xs font-semibold text-amber-600 uppercase tracking-wider">Batch ED < 60 Hari</span>
            <div class="text-2xl font-bold text-amber-600 mt-1">{{ $stats['batch_kritis'] }}</div>
            <span class="text-[11px] text-slate-500">Prioritas pengeluaran</span>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-rose-100 shadow-sm">
            <span class="text-xs font-semibold text-red-600 uppercase tracking-wider">Batch Kedaluwarsa</span>
            <div class="text-2xl font-bold text-red-600 mt-1">{{ $stats['batch_expired'] }}</div>
            <span class="text-[11px] text-slate-500">Wajib diblokir (Karantina)</span>
        </div>
    </div>

    <!-- Prescriptions Queue (Menunggu Obat) -->
    <div class="bg-white rounded-3xl border border-rose-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-base font-bold text-rose-950">Antrean Resep Masuk (Menunggu Penyerahan)</h3>
                <p class="text-xs text-slate-500">Resep diterbitkan dokter dari bilik poli, diproses dengan algoritma FEFO multi-batch.</p>
            </div>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">
                FEFO Enforcement
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-rose-100 text-xs">
                <thead>
                    <tr class="bg-rose-50/50 text-slate-600 font-semibold text-left">
                        <th class="py-3 px-4">No. Resep</th>
                        <th class="py-3 px-4">Waktu</th>
                        <th class="py-3 px-4">Pasien & No. RM</th>
                        <th class="py-3 px-4">Dokter Penulis</th>
                        <th class="py-3 px-4">Rincian Obat Diminta</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-50">
                    @forelse ($resepMenunggu as $r)
                        <tr class="hover:bg-rose-50/30 transition">
                            <td class="py-3 px-4 font-mono font-bold text-rose-950">{{ $r->no_resep }}</td>
                            <td class="py-3 px-4 font-mono text-slate-500 whitespace-nowrap">{{ $r->tanggal_resep?->format('H:i') }} WIB</td>
                            <td class="py-3 px-4">
                                <div class="font-semibold text-slate-800">{{ $r->rekamMedis->pendaftaran->pasien->nama_pasien }}</div>
                                <div class="font-mono text-[11px] text-rose-900">{{ $r->rekamMedis->pendaftaran->pasien->no_rm }}</div>
                            </td>
                            <td class="py-3 px-4 text-slate-600">{{ $r->rekamMedis->dokter->nama_dokter }}</td>
                            <td class="py-3 px-4">
                                <ul class="space-y-1">
                                    @foreach ($r->detail as $d)
                                        <li class="text-slate-700">
                                            <strong>{{ $d->obat->nama_obat }}</strong>: {{ $d->jumlah_diminta }} {{ $d->obat->satuan }}
                                            <span class="text-slate-500 italic text-[11px]">({{ $d->aturan_pakai }})</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <button type="button"
                                    onclick="medicalToast('info', 'Sprint 3 Apotek', 'Eksekusi penyerahan obat FEFO multi-batch dan cetak etiket akan aktif pada Sprint 3.')"
                                    class="px-3.5 py-1.5 rounded-xl text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 shadow-sm transition">
                                    Dispensasi FEFO
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">Tidak ada resep yang sedang menunggu penyerahan saat ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Drug Batches Approaching Expiration (< 60 Days) -->
    <div class="bg-white rounded-3xl border border-rose-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-base font-bold text-rose-950">Peringatan Batch Obat Mendekati Kedaluwarsa (< 60 Hari)</h3>
                <p class="text-xs text-slate-500">Standar Kefarmasian: Batch berisiko wajib diprioritaskan atau dipersiapkan retur.</p>
            </div>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                ⚠️ Early Warning System
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-rose-100 text-xs">
                <thead>
                    <tr class="bg-rose-50/50 text-slate-600 font-semibold text-left">
                        <th class="py-3 px-4">Kode & Nama Obat</th>
                        <th class="py-3 px-4">Nomor Batch</th>
                        <th class="py-3 px-4">Tgl. Kedaluwarsa</th>
                        <th class="py-3 px-4">Sisa Hari</th>
                        <th class="py-3 px-4">Stok Sisa</th>
                        <th class="py-3 px-4">Lokasi Rak</th>
                        <th class="py-3 px-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-50">
                    @forelse ($batchMendekatiEd as $b)
                        <tr class="hover:bg-rose-50/30 transition">
                            <td class="py-3 px-4">
                                <span class="font-bold text-rose-950">{{ $b->obat->nama_obat }}</span>
                                <div class="text-[11px] font-mono text-slate-500">{{ $b->obat->kode_obat }} ({{ $b->obat->golongan_obat }})</div>
                            </td>
                            <td class="py-3 px-4 font-mono font-semibold text-slate-700">{{ $b->nomor_batch }}</td>
                            <td class="py-3 px-4 font-mono text-slate-600">{{ $b->tanggal_kedaluwarsa?->format('d/m/Y') }}</td>
                            <td class="py-3 px-4 font-bold {{ $b->sisa_hari <= 30 ? 'text-rose-600' : 'text-amber-600' }}">
                                {{ $b->sisa_hari }} Hari
                            </td>
                            <td class="py-3 px-4 font-semibold text-rose-950">{{ $b->stok_sisa }} {{ $b->obat->satuan }}</td>
                            <td class="py-3 px-4 font-mono text-slate-600">{{ $b->lokasi_rak }}</td>
                            <td class="py-3 px-4">
                                @if ($b->sisa_hari <= 15)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800">
                                        KRITIS (Segera Retur)
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">
                                        WASPADA (< 60 Hari)
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-6 text-center text-slate-400">Seluruh batch obat dalam batas tanggal kedaluwarsa aman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
