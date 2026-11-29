@extends('layouts.app')

@section('title', 'Penulisan Resep Obat — ' . $pasien->nama_pasien)
@section('page_title', 'Bilik Peresepan Obat (Dokter)')

@section('content')
<div class="space-y-6" x-data="resepForm()">
    <!-- Patient Context Banner -->
    <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex items-center space-x-3">
                <h2 class="text-xl font-bold text-rose-950">{{ $pasien->nama_pasien }}</h2>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-mono font-bold bg-rose-100 text-rose-950 border border-rose-200">
                    {{ $pasien->no_rm }}
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">
                Diagnosa Utama: <strong class="text-rose-900 font-mono">{{ $rekamMedis->diagnosaUtama->icd->kode_icd ?? '-' }}</strong> — {{ $rekamMedis->diagnosaUtama->icd->nama_penyakit ?? 'Belum ada diagnosa' }}
            </p>
        </div>

        <div class="flex items-center space-x-3">
            @if ($pasien->riwayat_alergi)
                <div class="px-4 py-2 bg-rose-50 border border-rose-200 rounded-2xl text-xs">
                    <span class="font-bold text-rose-800 uppercase tracking-wider block text-[10px]">Alergi Pasien:</span>
                    <span class="font-semibold text-rose-950">{{ $pasien->riwayat_alergi }}</span>
                </div>
            @endif

            <a href="{{ route('rekam-medis.show', $rekamMedis) }}" class="px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-900 text-xs font-semibold rounded-xl border border-rose-200 transition">
                ← Buka Ringkasan RME
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-300 rounded-2xl text-xs text-rose-900 space-y-1">
            <div class="font-bold">Mohon periksa data resep obat:</div>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="formResep" action="{{ route('rekam-medis.resep.store') }}" method="POST" @submit.prevent="submitResep">
        @csrf
        <input type="hidden" name="rekam_medis_id" value="{{ $rekamMedis->rekam_medis_id }}">

        <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-rose-100">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center font-bold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-rose-950 uppercase tracking-wider">Item Resep Obat Elektronik</h3>
                        <p class="text-xs text-slate-500">Pilih obat dan tentukan jumlah serta aturan pakai pasien.</p>
                    </div>
                </div>

                <button type="button" @click="addItem()"
                        class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-sm shadow-rose-600/20 transition flex items-center space-x-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>+ Tambah Obat</span>
                </button>
            </div>

            <!-- Dynamic Items List -->
            <div class="space-y-3">
                <template x-for="(item, index) in items" :key="index">
                    <div class="p-4 bg-rose-50/30 rounded-2xl border border-rose-100 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-rose-950" x-text="'Item Obat #' + (index + 1)"></span>
                            <button type="button" @click="removeItem(index)" x-show="items.length > 1"
                                    class="text-xs text-rose-600 hover:text-rose-800 font-semibold flex items-center space-x-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                <span>Hapus</span>
                            </button>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                            <!-- Drug Selection -->
                            <div class="md:col-span-5">
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">
                                    Pilih Obat <span class="text-rose-600">*</span>
                                </label>
                                <select :name="'items[' + index + '][obat_id]'" x-model="item.obat_id" required
                                        class="w-full px-3 py-2 text-xs rounded-xl border border-rose-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white">
                                    <option value="">-- Pilih Obat Inventori --</option>
                                    @foreach ($obats as $obat)
                                        <option value="{{ $obat->obat_id }}">
                                            {{ $obat->nama_obat }} ({{ $obat->satuan }}) — Stok: {{ $obat->stok_total }} [{{ $obat->golongan_obat }}]
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Quantity -->
                            <div class="md:col-span-2">
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">
                                    Jumlah <span class="text-rose-600">*</span>
                                </label>
                                <input type="number" :name="'items[' + index + '][jumlah_diminta]'" x-model="item.jumlah_diminta"
                                       required min="1" placeholder="10"
                                       class="w-full px-3 py-2 text-xs rounded-xl border border-rose-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white">
                            </div>

                            <!-- Signa / Aturan Pakai -->
                            <div class="md:col-span-5">
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">
                                    Signa / Aturan Pakai <span class="text-rose-600">*</span>
                                </label>
                                <input type="text" :name="'items[' + index + '][aturan_pakai]'" x-model="item.aturan_pakai"
                                       required placeholder="Contoh: 3x1 tablet sesudah makan"
                                       class="w-full px-3 py-2 text-xs rounded-xl border border-rose-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white">
                            </div>
                        </div>

                        <!-- Catatan Khusus / Racikan -->
                        <div>
                            <label class="block text-[10px] font-semibold text-slate-500 mb-0.5">Catatan Tambahan / Instruksi Pasien (Opsional):</label>
                            <input type="text" :name="'items[' + index + '][catatan_racikan]'" x-model="item.catatan_racikan"
                                   placeholder="Contoh: Dihabiskan, jika demam saja, simpan di lemari es..."
                                   class="w-full px-3 py-1.5 text-xs rounded-lg border border-rose-100 text-slate-700 bg-white">
                        </div>
                    </div>
                </template>
            </div>

            <div class="pt-4 border-t border-rose-100 flex items-center justify-between">
                <a href="{{ route('rekam-medis.show', $rekamMedis) }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition">
                    Batal
                </a>

                <button type="submit"
                        class="px-6 py-2.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-md shadow-rose-600/20 transition flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>Terbitkan Resep ke Apotek →</span>
                </button>
            </div>
        </div>
    </form>
</div>

<script>
function resepForm() {
    return {
        items: [
            { obat_id: '', jumlah_diminta: 10, aturan_pakai: '3x1 tablet sesudah makan', catatan_racikan: '' }
        ],

        addItem() {
            this.items.push({
                obat_id: '',
                jumlah_diminta: 10,
                aturan_pakai: '3x1 tablet sesudah makan',
                catatan_racikan: ''
            });
        },

        removeItem(index) {
            if (this.items.length > 1) {
                this.items.splice(index, 1);
            }
        },

        submitResep() {
            for (let i = 0; i < this.items.length; i++) {
                if (!this.items[i].obat_id) {
                    medicalToast('error', 'Item Belum Lengkap', 'Silakan pilih obat untuk item #' + (i + 1));
                    return;
                }
                if (!this.items[i].jumlah_diminta || this.items[i].jumlah_diminta < 1) {
                    medicalToast('error', 'Jumlah Tidak Valid', 'Jumlah obat minimal 1 unit untuk item #' + (i + 1));
                    return;
                }
            }

            medicalConfirm(
                'Terbitkan Resep Elektronik',
                'Resep obat akan dikirim ke instalasi farmasi untuk ditelaah dan diserahkan berbasis FEFO. Lanjutkan?',
                'Ya, Terbitkan',
                () => {
                    document.getElementById('formResep').submit();
                }
            );
        }
    };
}
</script>
@endsection
