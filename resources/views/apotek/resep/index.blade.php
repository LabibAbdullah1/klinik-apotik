@extends('layouts.app')

@section('title', 'Antrean Resep Masuk Apotek')
@section('page_title', 'Antrean Resep Farmasi & Dispensasi FEFO')

@section('content')
<div class="space-y-6">
    <!-- Header & Filter Bar -->
    <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-rose-950">Antrean Resep Masuk Hari Ini</h2>
            <p class="text-xs text-slate-500">
                Resep elektronik dari bilik dokter diproses menggunakan algoritma FEFO (First Expired, First Out) berstandar PMK No. 73/2016.
            </p>
        </div>

        <form method="GET" action="{{ route('apotek.resep.index') }}" class="flex items-center gap-2">
            <input type="date" name="tanggal" value="{{ $tanggal }}"
                   class="px-3.5 py-2 text-xs font-semibold rounded-xl border border-rose-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white">
            <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                Terapkan
            </button>
        </form>
    </div>

    <!-- Active Prescriptions Queue (Menunggu Obat) -->
    <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center space-x-2">
                <span class="w-8 h-8 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center font-bold text-sm">
                    <svg class="w-5 h-5 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </span>
                <div>
                    <h3 class="text-base font-bold text-rose-950">Resep Menunggu Telaah & Penyerahan</h3>
                    <p class="text-xs text-slate-500">Periksa ketersediaan batch FEFO dan alergi pasien sebelum menyerahkan obat.</p>
                </div>
            </div>
            <span class="text-xs font-bold px-3 py-1 bg-amber-100 text-amber-900 rounded-full border border-amber-200">
                {{ $resepMenunggu->count() }} Menunggu
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-rose-100 text-xs">
                <thead>
                    <tr class="bg-rose-50/60 text-slate-700 font-semibold text-left">
                        <th class="py-3 px-4">No. Resep</th>
                        <th class="py-3 px-4">Waktu</th>
                        <th class="py-3 px-4">Pasien & No. RM</th>
                        <th class="py-3 px-4">Poli / Dokter Penulis</th>
                        <th class="py-3 px-4">Daftar Obat Diminta</th>
                        <th class="py-3 px-4 text-right">Aksi Telaah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-50">
                    @forelse ($resepMenunggu as $r)
                        <tr class="hover:bg-rose-50/30 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-rose-950">{{ $r->no_resep }}</td>
                            <td class="py-3.5 px-4 font-mono text-slate-500 whitespace-nowrap">{{ $r->tanggal_resep?->format('H:i') }} WIB</td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900">{{ $r->rekamMedis->pendaftaran->pasien->nama_pasien }}</div>
                                <div class="font-mono text-[11px] text-rose-900">{{ $r->rekamMedis->pendaftaran->pasien->no_rm }}</div>
                                @if ($r->rekamMedis->pendaftaran->pasien->riwayat_alergi)
                                    <span class="inline-block mt-0.5 px-1.5 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800">
                                        ⚠️ Alergi: {{ $r->rekamMedis->pendaftaran->pasien->riwayat_alergi }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-slate-800">{{ $r->rekamMedis->dokter->nama_dokter }}</div>
                                <div class="text-[11px] text-slate-500">{{ $r->rekamMedis->pendaftaran->jadwalPraktik->poli->nama_poli }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <ul class="space-y-1">
                                    @foreach ($r->detail as $d)
                                        <li class="text-slate-800">
                                            <strong>{{ $d->obat->nama_obat }}</strong>: {{ $d->jumlah_diminta }} {{ $d->obat->satuan }}
                                            <span class="text-slate-500 italic text-[11px]">({{ $d->aturan_pakai }})</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <a href="{{ route('apotek.resep.telaah', $r) }}"
                                   class="px-3.5 py-1.5 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl shadow-sm shadow-rose-600/20 transition flex items-center space-x-1.5 inline-flex">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                    </svg>
                                    <span>Telaah & Serahkan FEFO →</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                Tidak ada resep yang sedang menunggu penyerahan untuk tanggal ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Completed Prescriptions (Diserahkan) -->
    @if ($resepDiserahkan->isNotEmpty())
        <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center space-x-2">
                    <span class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-sm">
                        <svg class="w-5 h-5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-base font-bold text-rose-950">Resep Diserahkan Hari Ini (FEFO Tuntas)</h3>
                        <p class="text-xs text-slate-500">Stok obat telah terpotong per batch dan tercatat pada log audit.</p>
                    </div>
                </div>
                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800">
                    {{ $resepDiserahkan->count() }} Selesai
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-rose-100 text-xs">
                    <thead>
                        <tr class="bg-rose-50/40 text-slate-700 font-semibold text-left">
                            <th class="py-2.5 px-3">No. Resep</th>
                            <th class="py-2.5 px-3">Waktu Serah</th>
                            <th class="py-2.5 px-3">Pasien</th>
                            <th class="py-2.5 px-3">Apoteker Bertugas</th>
                            <th class="py-2.5 px-3">Status</th>
                            <th class="py-2.5 px-3 text-right">Etiket Thermal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rose-50">
                        @foreach ($resepDiserahkan as $rd)
                            <tr class="hover:bg-rose-50/20 transition">
                                <td class="py-2.5 px-3 font-mono font-bold text-rose-950">{{ $rd->no_resep }}</td>
                                <td class="py-2.5 px-3 font-mono text-slate-500">{{ $rd->waktu_serah?->format('H:i:s') }} WIB</td>
                                <td class="py-2.5 px-3 font-semibold text-slate-800">{{ $rd->rekamMedis->pendaftaran->pasien->nama_pasien }}</td>
                                <td class="py-2.5 px-3 text-slate-600">{{ $rd->apoteker->nama_apoteker ?? 'Apoteker Jaga' }}</td>
                                <td class="py-2.5 px-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                        Diserahkan (FEFO)
                                    </span>
                                </td>
                                <td class="py-2.5 px-3 text-right">
                                    <a href="{{ route('apotek.resep.etiket', $rd) }}"
                                       class="px-2.5 py-1 rounded-lg text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 transition inline-flex items-center space-x-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                                        </svg>
                                        <span>Cetak Etiket</span>
                                    </a>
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
