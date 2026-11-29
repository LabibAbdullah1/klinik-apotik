@extends('layouts.app')

@section('title', 'Telaah Resep & Alokasi FEFO — ' . $resep->no_resep)
@section('page_title', 'Telaah Resep & Alokasi Batch FEFO')

@section('content')
<div class="space-y-6">
    <!-- Header & Action Bar -->
    <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex items-center space-x-3">
                <h2 class="text-xl font-bold text-rose-950">Telaah Resep: {{ $resep->no_resep }}</h2>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                    Menunggu Penyerahan
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">
                Waktu Resep: {{ $resep->tanggal_resep?->format('d/m/Y H:i') }} WIB | Dokter: <strong>{{ $resep->rekamMedis->dokter->nama_dokter }}</strong>
            </p>
        </div>

        <a href="{{ route('apotek.resep.index') }}" class="px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-900 text-xs font-semibold rounded-xl border border-rose-200 transition">
            ← Kembali ke Antrean
        </a>
    </div>

    <!-- Patient Context & Safety Check Card -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Patient Identity -->
        <div class="bg-white p-5 rounded-3xl border border-rose-100 shadow-sm space-y-2">
            <span class="text-xs font-bold text-rose-900 uppercase tracking-wider block pb-2 border-b border-rose-100">
                Identitas Pasien
            </span>
            <div class="text-xs space-y-1 text-slate-700">
                <div class="flex justify-between">
                    <span class="text-slate-400">Nama:</span>
                    <strong class="text-slate-900">{{ $pasien->nama_pasien }}</strong>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">No. RM:</span>
                    <span class="font-mono font-bold text-rose-950">{{ $pasien->no_rm }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Usia / Gender:</span>
                    <span>{{ $pasien->usia_tahun }} Thn ({{ $pasien->jenis_kelamin }})</span>
                </div>
            </div>
        </div>

        <!-- Clinical Context -->
        <div class="bg-white p-5 rounded-3xl border border-rose-100 shadow-sm space-y-2">
            <span class="text-xs font-bold text-rose-900 uppercase tracking-wider block pb-2 border-b border-rose-100">
                Konteks Klinis & Diagnosa
            </span>
            <div class="text-xs space-y-1 text-slate-700">
                <div class="flex justify-between">
                    <span class="text-slate-400">Poli Pengirim:</span>
                    <strong class="text-slate-900">{{ $resep->rekamMedis->pendaftaran->jadwalPraktik->poli->nama_poli }}</strong>
                </div>
                <div>
                    <span class="text-slate-400 block">Diagnosa Utama:</span>
                    <span class="font-mono font-bold text-purple-950">{{ $resep->rekamMedis->diagnosaUtama->icd->kode_icd ?? '-' }}</span> — {{ $resep->rekamMedis->diagnosaUtama->icd->nama_penyakit ?? '-' }}
                </div>
            </div>
        </div>

        <!-- Allergy Alert Box -->
        <div class="p-5 rounded-3xl border {{ $pasien->riwayat_alergi ? 'bg-rose-50 border-rose-300' : 'bg-slate-50 border-slate-200' }} shadow-sm flex flex-col justify-between">
            <div>
                <span class="text-xs font-bold {{ $pasien->riwayat_alergi ? 'text-rose-900' : 'text-slate-600' }} uppercase tracking-wider block pb-2 border-b {{ $pasien->riwayat_alergi ? 'border-rose-200' : 'border-slate-200' }}">
                    Skrining Alergi Obat Pasien
                </span>
                <div class="mt-2 text-xs">
                    @if ($pasien->riwayat_alergi)
                        <div class="flex items-start space-x-2 text-rose-900">
                            <span class="text-base">⚠️</span>
                            <div>
                                <strong class="font-bold block">PERINGATAN ALERGI OBAT:</strong>
                                <span class="font-bold text-rose-950">{{ $pasien->riwayat_alergi }}</span>
                            </div>
                        </div>
                    @else
                        <span class="text-slate-500 italic">Tidak ada catatan alergi obat pada rekam medis pasien.</span>
                    @endif
                </div>
            </div>
            <span class="text-[10px] text-slate-400 mt-2 block">Standar PMK 73/2016 Skrining Farmasi</span>
        </div>
    </div>

    <!-- FEFO Multi-Batch Allocation Preview -->
    <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-rose-100">
            <div class="flex items-center space-x-2">
                <span class="w-8 h-8 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                    </svg>
                </span>
                <div>
                    <h3 class="text-sm font-bold text-rose-950 uppercase tracking-wider">Pratinjau Alokasi Batch FEFO Multi-Batch</h3>
                    <p class="text-xs text-slate-500">Sistem mengalokasikan batch secara otomatis berdasarkan tanggal kedaluwarsa paling awal.</p>
                </div>
            </div>

            @if ($seluruhStokTersedia)
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                    ✓ Stok Lengkap & Layak FEFO
                </span>
            @else
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800 border border-red-200">
                    ✕ Stok Obat Tidak Mencukupi
                </span>
            @endif
        </div>

        <div class="space-y-4">
            @foreach ($previewFefo as $item)
                <div class="p-4 rounded-2xl border {{ $item['stok_cukup'] ? 'bg-rose-50/20 border-rose-100' : 'bg-red-50/30 border-red-200' }} space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        <div>
                            <div class="flex items-center space-x-2">
                                <h4 class="text-sm font-bold text-rose-950">{{ $item['obat']->nama_obat }}</h4>
                                <span class="text-[10px] font-mono px-2 py-0.5 rounded bg-slate-100 text-slate-700">{{ $item['obat']->kode_obat }}</span>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-rose-100 text-rose-800">{{ $item['obat']->golongan_obat }}</span>
                            </div>
                            <p class="text-xs text-slate-600 mt-0.5">
                                Signa / Aturan: <strong class="text-slate-900">{{ $item['aturan_pakai'] }}</strong>
                            </p>
                        </div>

                        <div class="text-right">
                            <span class="text-xs text-slate-500">Jumlah Diminta:</span>
                            <div class="text-base font-bold text-rose-950">{{ $item['jumlah_diminta'] }} {{ $item['obat']->satuan }}</div>
                            <span class="text-[10px] text-slate-500">Total Stok Layak: {{ $item['stok_layak'] }} {{ $item['obat']->satuan }}</span>
                        </div>
                    </div>

                    <!-- Batch breakdown -->
                    <div class="pt-2 border-t border-rose-100">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 block mb-1.5">
                            Rencana Alokasi Batch (FEFO):
                        </span>

                        @if (!empty($item['alokasi_batch']))
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2">
                                @foreach ($item['alokasi_batch'] as $alok)
                                    <div class="p-2.5 bg-white rounded-xl border border-rose-100 text-xs flex items-center justify-between shadow-2xs">
                                        <div>
                                            <div class="font-mono font-bold text-rose-950">{{ $alok['nomor_batch'] }}</div>
                                            <div class="text-[10px] text-slate-500">ED: {{ $alok['tanggal_kedaluwarsa'] }} (Rak: {{ $alok['lokasi_rak'] }})</div>
                                            @if ($alok['sisa_hari'] <= 60)
                                                <span class="text-[9px] font-bold text-amber-700 bg-amber-50 px-1.5 py-0.2 rounded border border-amber-200">
                                                    ED &le; 60 hari
                                                </span>
                                            @endif
                                        </div>
                                        <div class="text-right">
                                            <span class="text-[10px] text-slate-400 uppercase font-bold block">Diambil</span>
                                            <span class="text-sm font-bold text-emerald-700 font-mono">{{ $alok['ambil'] }} {{ $item['obat']->satuan }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-3 bg-red-50 rounded-xl border border-red-200 text-xs text-red-800 font-semibold">
                                🚫 Tidak ada batch obat yang berstatus layak pakai (belum kedaluwarsa) untuk memenuhi resep ini.
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Execution Bar -->
    <div class="bg-gradient-to-r from-rose-900 to-rose-950 text-white p-6 rounded-3xl shadow-lg shadow-rose-950/20 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="text-xs space-y-1">
            <div class="font-bold text-sm text-white flex items-center space-x-1.5">
                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
                <span>Standar Penyerahan Obat PMK No. 73 Tahun 2016</span>
            </div>
            <p class="text-rose-200">
                Eksekusi penyerahan akan memanggil prosedur database <code class="font-mono text-white bg-white/20 px-1 py-0.5 rounded">sp_serahkan_resep_fefo</code> secara ACID, memotong stok sisa batch, dan menerbitkan etiket obat.
            </p>
        </div>

        <form id="formDispensasi" action="{{ route('apotek.resep.dispensasi', $resep) }}" method="POST">
            @csrf
            <button type="button" onclick="confirmDispensasi()"
                    {{ !$seluruhStokTersedia ? 'disabled' : '' }}
                    class="px-6 py-3 bg-emerald-500 hover:bg-emerald-400 disabled:bg-slate-500 disabled:cursor-not-allowed text-white text-xs font-bold rounded-xl shadow-md transition flex items-center space-x-2 whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                <span>Eksekusi Penyerahan Obat (FEFO) →</span>
            </button>
        </form>
    </div>
</div>

<script>
function confirmDispensasi() {
    medicalConfirm(
        'Konfirmasi Penyerahan Obat (FEFO)',
        'Apakah seluruh obat telah disiapkan sesuai telaah dan siap diserahkan kepada pasien? Stok batch akan terpotong secara permanen.',
        'Ya, Serahkan Obat',
        () => {
            document.getElementById('formDispensasi').submit();
        }
    );
}
</script>
@endsection
