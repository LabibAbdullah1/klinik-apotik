@extends('layouts.app')

@section('title', 'Etiket Obat & Struk Resep — ' . $resep->no_resep)
@section('page_title', 'Etiket Obat & Struk Penyerahan Resep')

@section('content')
<div class="space-y-6">
    <!-- Screen Header & Actions (Hidden during print) -->
    <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4 print:hidden">
        <div>
            <div class="flex items-center space-x-3">
                <h2 class="text-xl font-bold text-rose-950">Etiket & Struk Resep: {{ $resep->no_resep }}</h2>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                    ✓ Telah Diserahkan
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">
                Waktu Serah: {{ $resep->waktu_serah?->format('d F Y, H:i:s') }} WIB | Apoteker: <strong>{{ $resep->apoteker->nama_apoteker ?? 'Apoteker Jaga' }}</strong>
            </p>
        </div>

        <div class="flex items-center space-x-3">
            <button type="button" onclick="window.print()"
                    class="px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-sm shadow-rose-600/20 transition flex items-center space-x-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                <span>Cetak Etiket & Struk</span>
            </button>

            <a href="{{ route('apotek.resep.index') }}" class="px-4 py-2.5 bg-rose-50 hover:bg-rose-100 text-rose-900 text-xs font-semibold rounded-xl border border-rose-200 transition">
                ← Kembali ke Antrean
            </a>
        </div>
    </div>

    <!-- Printable Area: Thermal Drug Labels (Etiket Obat Pasien) -->
    <div class="space-y-6 print:space-y-4">
        <div class="text-xs font-bold uppercase tracking-wider text-rose-900 print:hidden">
            1. Lembar Etiket Obat Thermal (Ukuran Standar 80mm / Label Stiker)
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 print:grid-cols-1 print:gap-4">
            @foreach ($details as $detail)
                <div class="bg-white p-5 rounded-2xl border-2 border-slate-800 text-slate-900 shadow-sm print:shadow-none print:border-black print:rounded-none max-w-sm mx-auto w-full">
                    <!-- Etiket Header -->
                    <div class="text-center pb-2 border-b-2 border-slate-800">
                        <h4 class="font-bold text-xs uppercase tracking-tight">INSTALASI FARMASI APOTEK NASIONAL</h4>
                        <p class="text-[9px] text-slate-600">Jl. Jend. Sudirman No. 123, Pekanbaru | Telp: (0761) 12345</p>
                        <p class="text-[9px] font-semibold text-slate-700">SIPA: {{ $resep->apoteker->no_sipa ?? '1471/SIPA/2026/001' }}</p>
                    </div>

                    <!-- Metadata Pasien -->
                    <div class="py-2 text-[10px] space-y-0.5 border-b border-dashed border-slate-400">
                        <div class="flex justify-between">
                            <span>No. Resep: <strong class="font-mono">{{ $resep->no_resep }}</strong></span>
                            <span>Tgl: {{ $resep->waktu_serah?->format('d/m/Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Pasien: <strong class="uppercase">{{ $pasien->nama_pasien }}</strong></span>
                            <span class="font-mono font-bold">{{ $pasien->no_rm }}</span>
                        </div>
                    </div>

                    <!-- Detail Obat & Signa -->
                    <div class="py-3 text-center space-y-1">
                        <div class="font-bold text-sm text-slate-950 uppercase">{{ $detail->obat->nama_obat }}</div>
                        <div class="text-[11px] font-mono text-slate-700">Jumlah: {{ $detail->jumlah_diminta }} {{ $detail->obat->satuan }}</div>

                        <div class="my-2 py-1.5 px-2 bg-slate-100 rounded-lg border border-slate-300 print:bg-transparent print:border-black">
                            <span class="text-[9px] uppercase font-bold text-slate-500 block">Aturan Pakai:</span>
                            <div class="font-extrabold text-sm uppercase text-slate-950">{{ $detail->aturan_pakai }}</div>
                        </div>

                        @if ($detail->catatan_racikan)
                            <p class="text-[9px] italic text-slate-600">Catatan: {{ $detail->catatan_racikan }}</p>
                        @endif
                    </div>

                    <!-- Batch & Expiry Breakdown -->
                    <div class="pt-2 border-t border-slate-800 text-[9px] space-y-0.5">
                        <div class="font-semibold text-slate-700">Alokasi Batch FEFO:</div>
                        @foreach ($detail->penyerahanBatch as $penyerahan)
                            <div class="flex justify-between font-mono text-slate-800">
                                <span>Batch: {{ $penyerahan->batch->nomor_batch }} (ED: {{ $penyerahan->batch->tanggal_kedaluwarsa?->format('m/y') }})</span>
                                <span>{{ $penyerahan->jumlah_diambil }} {{ $detail->obat->satuan }}</span>
                            </div>
                        @endforeach
                    </div>

                    <!-- Footer Warning -->
                    <div class="mt-2 pt-1 border-t border-dashed border-slate-300 text-center text-[8px] text-slate-500">
                        SEMOGA LEKAS SEMBUH • SIMPAN DI TEMPAT SEJUK & KERING
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Receipt / Struk Penyerahan Obat Pasien -->
        <div class="text-xs font-bold uppercase tracking-wider text-rose-900 pt-6 print:pt-4 print:hidden">
            2. Struk Penyerahan Obat & Rincian Farmasi
        </div>

        <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm print:border-none print:shadow-none print:p-0">
            <div class="max-w-2xl mx-auto space-y-4">
                <div class="text-center pb-3 border-b border-rose-100">
                    <h3 class="text-base font-bold text-rose-950">BUKTI PENYERAHAN RESEP KLINIK & APOTEK</h3>
                    <p class="text-xs text-slate-500">Klinik Pratama & Apotek Nasional (Pekanbaru)</p>
                </div>

                <div class="grid grid-cols-2 gap-4 text-xs text-slate-700 pb-3 border-b border-rose-50">
                    <div>
                        <div>No. Resep: <strong class="font-mono text-rose-950">{{ $resep->no_resep }}</strong></div>
                        <div>No. RM Pasien: <strong class="font-mono">{{ $pasien->no_rm }}</strong></div>
                        <div>Nama Pasien: <strong>{{ $pasien->nama_pasien }}</strong></div>
                    </div>
                    <div class="text-right">
                        <div>Waktu Selesai: {{ $resep->waktu_serah?->format('d/m/Y H:i') }} WIB</div>
                        <div>Dokter Penulis: {{ $resep->rekamMedis->dokter->nama_dokter }}</div>
                        <div>Apoteker: {{ $resep->apoteker->nama_apoteker ?? 'Apoteker Jaga' }}</div>
                    </div>
                </div>

                <table class="min-w-full divide-y divide-rose-100 text-xs">
                    <thead>
                        <tr class="bg-rose-50/50 text-slate-700 font-semibold text-left">
                            <th class="py-2 px-3">No</th>
                            <th class="py-2 px-3">Nama Obat</th>
                            <th class="py-2 px-3">Aturan Pakai</th>
                            <th class="py-2 px-3 text-center">Jumlah</th>
                            <th class="py-2 px-3 text-right">Harga Satuan</th>
                            <th class="py-2 px-3 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rose-50">
                        @php $grandTotal = 0; @endphp
                        @foreach ($details as $index => $d)
                            @php
                                $subtotal = $d->jumlah_diminta * $d->obat->harga_jual;
                                $grandTotal += $subtotal;
                            @endphp
                            <tr>
                                <td class="py-2 px-3 font-semibold text-slate-500">{{ $index + 1 }}</td>
                                <td class="py-2 px-3">
                                    <strong class="text-slate-900">{{ $d->obat->nama_obat }}</strong>
                                    <div class="text-[10px] text-slate-500 font-mono">
                                        Batch: {{ $d->penyerahanBatch->pluck('batch.nomor_batch')->join(', ') }}
                                    </div>
                                </td>
                                <td class="py-2 px-3 text-slate-700">{{ $d->aturan_pakai }}</td>
                                <td class="py-2 px-3 text-center font-mono">{{ $d->jumlah_diminta }} {{ $d->obat->satuan }}</td>
                                <td class="py-2 px-3 text-right font-mono">Rp {{ number_format($d->obat->harga_jual, 0, ',', '.') }}</td>
                                <td class="py-2 px-3 text-right font-mono font-bold text-slate-900">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="border-t-2 border-rose-200 bg-rose-50/30">
                            <td colspan="5" class="py-2.5 px-3 text-right font-bold text-rose-950 uppercase">Total Biaya Obat:</td>
                            <td class="py-2.5 px-3 text-right font-mono font-bold text-base text-rose-950">
                                Rp {{ number_format($grandTotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>

                <div class="pt-6 flex justify-between text-xs text-center text-slate-600">
                    <div>
                        <p class="mb-12">Penerima Obat,</p>
                        <p class="font-bold">({{ $pasien->nama_pasien }})</p>
                    </div>
                    <div>
                        <p class="mb-12">Apoteker Penanggung Jawab,</p>
                        <p class="font-bold underline">({{ $resep->apoteker->nama_apoteker ?? 'Apoteker Jaga' }})</p>
                        <p class="text-[10px] text-slate-500 font-mono">SIPA: {{ $resep->apoteker->no_sipa ?? '1471/SIPA/2026/001' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
