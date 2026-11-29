@extends('layouts.app')

@section('title', 'Pemeriksaan Klinis Pasien — ' . $pasien->nama_pasien)
@section('page_title', 'Bilik Pemeriksaan Dokter (RME)')

@section('content')
<div class="space-y-6" x-data="pemeriksaanForm()">
    <!-- Patient Profile & Clinical Context Banner -->
    <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
        <div class="flex items-start space-x-4">
            <div class="w-14 h-14 rounded-2xl bg-rose-600 text-white flex items-center justify-center font-bold text-xl shadow-md shadow-rose-600/20">
                #{{ $pendaftaran->nomor_antrean }}
            </div>
            <div>
                <div class="flex items-center space-x-3">
                    <h2 class="text-xl font-bold text-rose-950">{{ $pasien->nama_pasien }}</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-mono font-bold bg-rose-100 text-rose-950 border border-rose-200">
                        {{ $pasien->no_rm }}
                    </span>
                </div>
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-1 text-xs text-slate-600">
                    <span>NIK: <strong class="font-mono">{{ $pasien->nik }}</strong></span>
                    <span>•</span>
                    <span>Usia: <strong>{{ $pasien->usia_tahun }} Tahun</strong></span>
                    <span>•</span>
                    <span>Jenis Kelamin: <strong>{{ $pasien->jenis_kelamin === 'L' ? 'Laki-Laki' : 'Perempuan' }}</strong></span>
                    <span>•</span>
                    <span>Gol. Darah: <strong>{{ $pasien->golongan_darah ?: '-' }}</strong></span>
                </div>
            </div>
        </div>

        <div class="flex flex-col md:flex-row items-start md:items-center gap-3">
            @if ($pasien->riwayat_alergi)
                <div class="px-4 py-2.5 bg-rose-50 border border-rose-200 rounded-2xl text-xs">
                    <span class="font-bold text-rose-800 uppercase tracking-wider block text-[10px]">Riwayat Alergi Pasien</span>
                    <span class="font-semibold text-rose-950">{{ $pasien->riwayat_alergi }}</span>
                </div>
            @endif

            <div class="px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs">
                <span class="font-bold text-slate-500 uppercase tracking-wider block text-[10px]">Poli & Jadwal</span>
                <span class="font-bold text-slate-900">{{ $pendaftaran->jadwalPraktik->poli->nama_poli }}</span> — {{ $pendaftaran->jadwalPraktik->dokter->nama_dokter }}
            </div>
        </div>
    </div>

    <!-- Initial Complaint Alert -->
    <div class="p-4 bg-amber-50/70 border border-amber-200 rounded-2xl flex items-start space-x-3 text-xs text-amber-900">
        <span class="text-base">📋</span>
        <div>
            <strong class="font-bold">Keluhan Awal Pendaftaran:</strong>
            <span class="italic">"{{ $pendaftaran->keluhan_awal }}"</span>
        </div>
    </div>

    @if ($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-300 rounded-2xl text-xs text-rose-900 space-y-1">
            <div class="font-bold">Mohon perbaiki isian data pemeriksaan:</div>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- Riwayat Medis Terdahulu (Sidebar) -->
        <div class="lg:col-span-1 space-y-4">
            <div class="bg-white p-5 rounded-3xl border border-rose-100 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-rose-100 mb-3">
                    <h3 class="text-xs font-bold text-rose-950 uppercase tracking-wider">Riwayat Medis Pasien</h3>
                    <span class="text-[10px] font-bold text-rose-800 bg-rose-50 px-2 py-0.5 rounded-full">
                        {{ $riwayatMedis->count() }} Kunjungan
                    </span>
                </div>

                <div class="space-y-3 max-h-[600px] overflow-y-auto pr-1">
                    @forelse ($riwayatMedis as $rm)
                        <div class="p-3 bg-rose-50/40 rounded-2xl border border-rose-100 text-xs space-y-1.5 hover:bg-rose-50 transition">
                            <div class="flex items-center justify-between text-[11px]">
                                <span class="font-mono text-slate-500 font-semibold">{{ $rm->waktu_periksa?->format('d/m/Y') }}</span>
                                <span class="text-rose-900 font-medium">{{ $rm->dokter->nama_dokter }}</span>
                            </div>

                            <div>
                                <span class="text-[10px] text-slate-400 font-semibold block uppercase">Diagnosa Utama:</span>
                                <span class="font-bold text-rose-950 font-mono">{{ $rm->diagnosaUtama->icd->kode_icd ?? '-' }}</span>
                                <span class="text-slate-800 text-[11px] block">{{ $rm->diagnosaUtama->icd->nama_penyakit ?? '' }}</span>
                            </div>

                            <div class="pt-1 border-t border-rose-100 text-[11px] text-slate-600">
                                <span class="italic">"{{ Str::limit($rm->anamnesis, 60) }}"</span>
                            </div>

                            <div class="pt-1 text-right">
                                <a href="{{ route('rekam-medis.show', $rm) }}" target="_blank"
                                   class="text-[10px] font-bold text-rose-700 hover:text-rose-900 underline">
                                    Detail RME ↗
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-slate-400 text-xs">
                            Belum ada riwayat pemeriksaan sebelumnya untuk pasien ini.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Form SOAP & Vital Signs Main Area -->
        <div class="lg:col-span-3 space-y-6">
            <form id="formPemeriksaan" action="{{ route('poli.store') }}" method="POST" @submit.prevent="submitForm">
                @csrf
                <input type="hidden" name="pendaftaran_id" value="{{ $pendaftaran->pendaftaran_id }}">

                <!-- CARD 1: Tanda-Tanda Vital & Antropometri -->
                <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm space-y-4 mb-6">
                    <div class="flex items-center justify-between pb-3 border-b border-rose-100">
                        <div class="flex items-center space-x-2">
                            <span class="w-8 h-8 rounded-xl bg-rose-100 text-rose-800 flex items-center justify-center font-bold text-sm">
                                📊
                            </span>
                            <h3 class="text-sm font-bold text-rose-950 uppercase tracking-wider">Tanda Vital & Antropometri</h3>
                        </div>
                        <span class="text-[11px] text-slate-500 font-medium">Standar Evaluasi Klinis Awal</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Tekanan Darah -->
                        <div>
                            <label for="tekanan_darah" class="block text-xs font-bold text-rose-950 mb-1">
                                Tekanan Darah (mmHg) <span class="text-rose-600">*</span>
                            </label>
                            <input type="text" id="tekanan_darah" name="tekanan_darah"
                                   value="{{ old('tekanan_darah', '120/80') }}" required
                                   placeholder="120/80"
                                   class="w-full px-3.5 py-2.5 text-xs font-mono font-semibold rounded-xl border border-rose-200 text-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-rose-50/20">
                            <span class="text-[10px] text-slate-400 mt-1 block">Format: sistol/diastol (contoh: 120/80)</span>
                        </div>

                        <!-- Suhu Tubuh -->
                        <div>
                            <label for="suhu_tubuh" class="block text-xs font-bold text-rose-950 mb-1">
                                Suhu Tubuh (°C) <span class="text-rose-600">*</span>
                            </label>
                            <input type="number" step="0.1" id="suhu_tubuh" name="suhu_tubuh"
                                   value="{{ old('suhu_tubuh', '36.5') }}" required
                                   min="30" max="45"
                                   class="w-full px-3.5 py-2.5 text-xs font-mono font-semibold rounded-xl border border-rose-200 text-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-rose-50/20">
                            <span class="text-[10px] text-slate-400 mt-1 block">Rentang normal: 36.1 - 37.2 °C</span>
                        </div>

                        <!-- Nadi -->
                        <div>
                            <label for="nadi" class="block text-xs font-bold text-rose-950 mb-1">
                                Denyut Nadi (bpm) <span class="text-rose-600">*</span>
                            </label>
                            <input type="number" id="nadi" name="nadi"
                                   value="{{ old('nadi', '80') }}" required
                                   min="30" max="250"
                                   class="w-full px-3.5 py-2.5 text-xs font-mono font-semibold rounded-xl border border-rose-200 text-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-rose-50/20">
                            <span class="text-[10px] text-slate-400 mt-1 block">Rentang istirahat: 60 - 100 bpm</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2 border-t border-rose-50">
                        <!-- Berat Badan -->
                        <div>
                            <label for="berat_badan" class="block text-xs font-bold text-rose-950 mb-1">
                                Berat Badan (kg) <span class="text-rose-600">*</span>
                            </label>
                            <input type="number" step="0.1" id="berat_badan" name="berat_badan"
                                   x-model="beratBadan" @input="calcBmi()"
                                   value="{{ old('berat_badan', '60.0') }}" required
                                   min="1" max="300"
                                   class="w-full px-3.5 py-2.5 text-xs font-mono font-semibold rounded-xl border border-rose-200 text-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-rose-50/20">
                        </div>

                        <!-- Tinggi Badan -->
                        <div>
                            <label for="tinggi_badan" class="block text-xs font-bold text-rose-950 mb-1">
                                Tinggi Badan (cm) <span class="text-rose-600">*</span>
                            </label>
                            <input type="number" step="0.1" id="tinggi_badan" name="tinggi_badan"
                                   x-model="tinggiBadan" @input="calcBmi()"
                                   value="{{ old('tinggi_badan', '165.0') }}" required
                                   min="30" max="250"
                                   class="w-full px-3.5 py-2.5 text-xs font-mono font-semibold rounded-xl border border-rose-200 text-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-rose-50/20">
                        </div>

                        <!-- Kalkulator BMI Real-Time -->
                        <div>
                            <label class="block text-xs font-bold text-rose-950 mb-1">Indeks Massa Tubuh (IMT / BMI)</label>
                            <div class="px-3.5 py-2 rounded-xl border border-rose-100 bg-rose-50/50 flex items-center justify-between">
                                <span class="text-base font-bold font-mono text-rose-950" x-text="bmiValue || '-'"></span>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full"
                                      :class="{
                                          'bg-amber-100 text-amber-800': bmiCategory === 'Kurus (Underweight)',
                                          'bg-emerald-100 text-emerald-800': bmiCategory === 'Normal (Ideal)',
                                          'bg-orange-100 text-orange-800': bmiCategory === 'Kelebihan (Overweight)',
                                          'bg-rose-100 text-rose-800': bmiCategory === 'Obesitas'
                                      }"
                                      x-text="bmiCategory || 'Menunggu data'">
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CARD 2: Catatan SOAP (Subjektif & Objektif) -->
                <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm space-y-4 mb-6">
                    <div class="flex items-center space-x-2 pb-3 border-b border-rose-100">
                        <span class="w-8 h-8 rounded-xl bg-blue-100 text-blue-800 flex items-center justify-center font-bold text-sm">
                            📝
                        </span>
                        <h3 class="text-sm font-bold text-rose-950 uppercase tracking-wider">Catatan SOAP (Subjektif & Objektif)</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- S: Subjektif -->
                        <div>
                            <label for="anamnesis" class="block text-xs font-bold text-rose-950 mb-1">
                                [S] Anamnesis / Keluhan Utama Pasien <span class="text-rose-600">*</span>
                            </label>
                            <textarea id="anamnesis" name="anamnesis" rows="4" required
                                      placeholder="Deskripsikan riwayat keluhan sekarang, onset, intensitas, faktor yang memperberat..."
                                      class="w-full p-3 text-xs rounded-xl border border-rose-200 text-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white">{{ old('anamnesis', $pendaftaran->keluhan_awal) }}</textarea>
                            <span class="text-[10px] text-slate-400 block mt-1">Minimal 5 karakter deskripsi klinis</span>
                        </div>

                        <!-- O: Objektif -->
                        <div>
                            <label for="pemeriksaan_fisik" class="block text-xs font-bold text-rose-950 mb-1">
                                [O] Pemeriksaan Fisik & Penunjang <span class="text-rose-600">*</span>
                            </label>
                            <textarea id="pemeriksaan_fisik" name="pemeriksaan_fisik" rows="4" required
                                      placeholder="Kepala/Leher: dbn, Thoraks: Cor/Pulmo sonor, vesikuler, Abdomen: supel, BU (+)..."
                                      class="w-full p-3 text-xs rounded-xl border border-rose-200 text-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white">{{ old('pemeriksaan_fisik', 'Keadaan umum: Tampak sakit ringan. Kesadaran: Compos Mentis. Kepala/Leher: dbn. Thorax: Vesikuler +/+, Rhonki -/-, Wheezing -/-. Abdomen: Supel, nyeri tekan (-), BU (+) normal. Ekstremitas: Akral hangat, CRT < 2 detik.') }}</textarea>
                            <span class="text-[10px] text-slate-400 block mt-1">Pemeriksaan fisik objektif head-to-toe</span>
                        </div>
                    </div>
                </div>

                <!-- CARD 3: [A] Asesmen - ICD-10 Diagnosis Hierarchy Picker -->
                <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm space-y-4 mb-6">
                    <div class="flex items-center justify-between pb-3 border-b border-rose-100">
                        <div class="flex items-center space-x-2">
                            <span class="w-8 h-8 rounded-xl bg-purple-100 text-purple-800 flex items-center justify-center font-bold text-sm">
                                🏷️
                            </span>
                            <h3 class="text-sm font-bold text-rose-950 uppercase tracking-wider">[A] Diagnosa ICD-10 (Asesmen Klinis)</h3>
                        </div>
                        <span class="text-[11px] font-bold text-purple-900 bg-purple-50 px-2.5 py-0.5 rounded-full border border-purple-200">
                            Wajib: Tepat 1 Diagnosa Utama + N Sekunder
                        </span>
                    </div>

                    <!-- Diagnosa Utama Section -->
                    <div class="p-4 bg-purple-50/40 rounded-2xl border border-purple-100 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-purple-950 uppercase tracking-wider">1. Diagnosa Utama (Primary Diagnosis)</span>
                            <span class="text-[10px] font-bold text-rose-700">* Wajib Tepat Satu</span>
                        </div>

                        <!-- Fast Search Autocomplete -->
                        <div>
                            <label for="search_utama" class="block text-xs font-semibold text-slate-700 mb-1">Cari Cepat ICD-10 (Kode / Nama Penyakit):</label>
                            <div class="relative">
                                <input type="text" id="search_utama" x-model="searchQueryUtama" @input.debounce.300ms="searchIcdUtama()"
                                       placeholder="Ketik kode (mis: I10, J00) atau nama penyakit (mis: Hipertensi, ISPA)..."
                                       class="w-full px-3.5 py-2 text-xs rounded-xl border border-purple-200 text-slate-900 focus:outline-none focus:ring-2 focus:ring-purple-500 bg-white">

                                <!-- Search Results Dropdown -->
                                <div x-show="searchResultsUtama.length > 0" @click.outside="searchResultsUtama = []"
                                     class="absolute z-20 left-0 right-0 mt-1 bg-white rounded-xl shadow-lg border border-purple-200 max-h-48 overflow-y-auto">
                                    <template x-for="item in searchResultsUtama" :key="item.icd_id">
                                        <div @click="selectDiagnosaUtama(item)"
                                             class="p-2.5 hover:bg-purple-50 cursor-pointer text-xs border-b border-purple-50 flex items-center justify-between">
                                            <div>
                                                <span class="font-bold font-mono text-purple-900" x-text="item.kode_icd"></span>
                                                <span class="text-slate-800 ml-1.5" x-text="item.nama_penyakit"></span>
                                                <div class="text-[10px] text-slate-400" x-text="item.path"></div>
                                            </div>
                                            <span class="text-[10px] px-2 py-0.5 rounded bg-purple-100 text-purple-800 font-semibold" x-text="item.tingkat"></span>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- Or 3-Tier Cascading Selector (Bab -> Blok -> Kategori) -->
                        <div class="pt-2 border-t border-purple-100">
                            <span class="text-[11px] font-semibold text-slate-500 block mb-2">Atau telusuri hierarki ICD-10 (Bab → Blok → Kategori):</span>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-600 mb-0.5">Tingkat 1: Bab ICD-10</label>
                                    <select x-model="selectedBab" @change="onBabChange()" class="w-full px-3 py-1.5 text-xs rounded-xl border border-purple-200 bg-white text-slate-800">
                                        <option value="">-- Pilih Bab --</option>
                                        @foreach ($babs as $bab)
                                            <option value="{{ $bab->icd_id }}">{{ $bab->kode_icd }} - {{ Str::limit($bab->nama_penyakit, 35) }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-bold text-slate-600 mb-0.5">Tingkat 2: Blok ICD-10</label>
                                    <select x-model="selectedBlok" @change="onBlokChange()" :disabled="bloks.length === 0" class="w-full px-3 py-1.5 text-xs rounded-xl border border-purple-200 bg-white text-slate-800 disabled:bg-slate-100">
                                        <option value="">-- Pilih Blok --</option>
                                        <template x-for="b in bloks" :key="b.icd_id">
                                            <option :value="b.icd_id" x-text="b.kode_icd + ' - ' + b.nama_penyakit"></option>
                                        </template>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-bold text-slate-600 mb-0.5">Tingkat 3: Kategori / Diagnosa</label>
                                    <select x-model="selectedKategori" @change="onKategoriChange()" :disabled="kategoris.length === 0" class="w-full px-3 py-1.5 text-xs rounded-xl border border-purple-200 bg-white text-slate-800 disabled:bg-slate-100">
                                        <option value="">-- Pilih Kategori --</option>
                                        <template x-for="k in kategoris" :key="k.icd_id">
                                            <option :value="k.icd_id" x-text="k.kode_icd + ' - ' + k.nama_penyakit"></option>
                                        </template>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Selected Diagnosa Utama Badge & Input -->
                        <div class="pt-2">
                            <input type="hidden" name="diagnosa_utama_id" :value="diagnosaUtama.icd_id" required>
                            <template x-if="diagnosaUtama.icd_id">
                                <div class="p-3 bg-white rounded-xl border border-purple-200 flex items-center justify-between">
                                    <div>
                                        <span class="text-[10px] uppercase font-bold text-purple-700 block">Diagnosa Utama Terpilih:</span>
                                        <span class="text-sm font-bold font-mono text-purple-950" x-text="diagnosaUtama.kode_icd"></span>
                                        <span class="text-xs font-semibold text-slate-900 ml-1.5" x-text="diagnosaUtama.nama_penyakit"></span>
                                    </div>
                                    <button type="button" @click="resetDiagnosaUtama()" class="text-xs text-rose-600 hover:text-rose-800 font-bold">
                                        Ganti
                                    </button>
                                </div>
                            </template>
                            <template x-if="!diagnosaUtama.icd_id">
                                <div class="p-3 bg-amber-50 rounded-xl border border-amber-200 text-xs text-amber-800">
                                    ⚠️ Belum ada diagnosa utama yang dipilih. Silakan cari kode di atas.
                                </div>
                            </template>
                        </div>

                        <!-- Keterangan Tambahan Diagnosa Utama -->
                        <div>
                            <label for="diagnosa_utama_keterangan" class="block text-[11px] font-semibold text-slate-700 mb-0.5">Keterangan Spesifik Diagnosa Utama (Opsional):</label>
                            <input type="text" id="diagnosa_utama_keterangan" name="diagnosa_utama_keterangan"
                                   placeholder="Contoh: Derajat II tidak terkontrol, riwayat konsumsi obat tidak teratur..."
                                   class="w-full px-3 py-1.5 text-xs rounded-xl border border-purple-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-purple-500 bg-white">
                        </div>
                    </div>

                    <!-- Diagnosa Sekunder Section (Dynamic Repeater) -->
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-3">
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-xs font-bold text-slate-900 uppercase tracking-wider">2. Diagnosa Sekunder (Secondary Diagnoses)</span>
                                <span class="text-[10px] text-slate-500 block">Komorbiditas / penyulit lain yang ditemukan (opsional)</span>
                            </div>
                            <button type="button" @click="addDiagnosaSekunder()"
                                    class="px-3 py-1.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold rounded-xl shadow-sm transition">
                                + Tambah Sekunder
                            </button>
                        </div>

                        <div class="space-y-2">
                            <template x-for="(sec, index) in diagnosaSekunderList" :key="index">
                                <div class="p-3 bg-white rounded-xl border border-slate-200 space-y-2">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[11px] font-bold text-slate-700" x-text="'Diagnosa Sekunder #' + (index + 1)"></span>
                                        <button type="button" @click="removeDiagnosaSekunder(index)" class="text-xs text-rose-600 hover:text-rose-800 font-bold">
                                            Hapus
                                        </button>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-[10px] font-semibold text-slate-600 mb-0.5">Pilih ICD-10 Sekunder:</label>
                                            <input type="hidden" :name="'diagnosa_sekunder[' + index + '][icd_id]'" :value="sec.icd_id">
                                            <div class="relative">
                                                <input type="text" x-model="sec.searchQuery" @input.debounce.300ms="searchIcdSekunder(index)"
                                                       :placeholder="sec.kode_icd ? (sec.kode_icd + ' - ' + sec.nama_penyakit) : 'Cari ICD-10...'"
                                                       class="w-full px-3 py-1.5 text-xs rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-slate-400">

                                                <div x-show="sec.searchResults && sec.searchResults.length > 0" @click.outside="sec.searchResults = []"
                                                     class="absolute z-20 left-0 right-0 mt-1 bg-white rounded-xl shadow-lg border border-slate-200 max-h-40 overflow-y-auto">
                                                    <template x-for="item in sec.searchResults" :key="item.icd_id">
                                                        <div @click="selectDiagnosaSekunder(index, item)"
                                                             class="p-2 hover:bg-slate-50 cursor-pointer text-xs border-b border-slate-50">
                                                            <span class="font-bold font-mono text-slate-900" x-text="item.kode_icd"></span>
                                                            <span class="text-slate-700 ml-1" x-text="item.nama_penyakit"></span>
                                                        </div>
                                                    </template>
                                                </div>
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block text-[10px] font-semibold text-slate-600 mb-0.5">Keterangan Tambahan:</label>
                                            <input type="text" :name="'diagnosa_sekunder[' + index + '][keterangan]'" x-model="sec.keterangan"
                                                   placeholder="Catatan keparahan / durasi..."
                                                   class="w-full px-3 py-1.5 text-xs rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-slate-400">
                                        </div>
                                    </div>
                                </div>
                            </template>

                            <template x-if="diagnosaSekunderList.length === 0">
                                <div class="py-3 text-center text-slate-400 text-xs italic">
                                    Tidak ada diagnosa sekunder. Klik "+ Tambah Sekunder" jika pasien memiliki penyakit penyerta.
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- CARD 4: [P] Plan (Tindakan & Edukasi Pasien) -->
                <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm space-y-4 mb-6">
                    <div class="flex items-center space-x-2 pb-3 border-b border-rose-100">
                        <span class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-sm">
                            📋
                        </span>
                        <h3 class="text-sm font-bold text-rose-950 uppercase tracking-wider">[P] Rencana Medis & Edukasi Pasien</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Tindakan Medis -->
                        <div>
                            <label for="tindakan_medis" class="block text-xs font-bold text-rose-950 mb-1">
                                Tindakan Medis / Terapi Non-Farmakologis
                            </label>
                            <textarea id="tindakan_medis" name="tindakan_medis" rows="3"
                                      placeholder="Pembersihan luka, nebulizer, kompres hangat, rujukan spesialis..."
                                      class="w-full p-3 text-xs rounded-xl border border-rose-200 text-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white">{{ old('tindakan_medis') }}</textarea>
                        </div>

                        <!-- Catatan Edukasi Pasien -->
                        <div>
                            <label for="catatan_edukasi" class="block text-xs font-bold text-rose-950 mb-1">
                                Edukasi & Rekomendasi Pola Hidup Pasien
                            </label>
                            <textarea id="catatan_edukasi" name="catatan_edukasi" rows="3"
                                      placeholder="Diet rendah garam, istirahat cukup, hindari makanan pedas/asam, kontrol ulang 3 hari..."
                                      class="w-full p-3 text-xs rounded-xl border border-rose-200 text-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white">{{ old('catatan_edukasi') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Regulatory Compliance & Submit Action Bar -->
                <div class="bg-gradient-to-r from-rose-900 to-rose-950 text-white p-6 rounded-3xl shadow-lg shadow-rose-950/20 space-y-4">
                    <div class="flex items-start space-x-3 text-xs text-rose-200">
                        <span class="text-xl">🔒</span>
                        <div>
                            <strong class="text-white block font-semibold mb-0.5">PERINGATAN REGULASI PMK NO. 24 TAHUN 2022 (KEKEKALAN REKAM MEDIS ELEKTRONIK):</strong>
                            Data pemeriksaan klinis ini bersifat <span class="underline font-bold text-white">permanen dan append-only</span>. Setelah Anda menekan tombol "Kunci & Simpan Rekam Medis", data tersimpan ke basis data secara terkunci dan tidak dapat diubah (UPDATE) atau dihapus (DELETE). Setiap koreksi lanjutan di masa mendatang wajib melalui penambahan Addendum Rekam Medis.
                        </div>
                    </div>

                    <div class="pt-4 border-t border-rose-800/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <a href="{{ route('poli.antrean') }}" class="px-4 py-2.5 bg-white/10 hover:bg-white/20 text-white text-xs font-semibold rounded-xl transition text-center">
                            ← Kembali ke Antrean
                        </a>

                        <button type="submit"
                                class="px-6 py-2.5 bg-rose-500 hover:bg-rose-400 text-white text-xs font-bold rounded-xl shadow-md transition text-center">
                            Kunci & Simpan Rekam Medis Permanen (RME) →
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function pemeriksaanForm() {
    return {
        beratBadan: 60.0,
        tinggiBadan: 165.0,
        bmiValue: '22.0',
        bmiCategory: 'Normal (Ideal)',

        searchQueryUtama: '',
        searchResultsUtama: [],
        selectedBab: '',
        selectedBlok: '',
        selectedKategori: '',
        bloks: [],
        kategoris: [],

        diagnosaUtama: {
            icd_id: null,
            kode_icd: '',
            nama_penyakit: ''
        },

        diagnosaSekunderList: [],

        init() {
            this.calcBmi();
        },

        calcBmi() {
            const bb = parseFloat(this.beratBadan);
            const tbMeter = parseFloat(this.tinggiBadan) / 100;
            if (!bb || !tbMeter || tbMeter <= 0) {
                this.bmiValue = '';
                this.bmiCategory = '';
                return;
            }
            const bmi = bb / (tbMeter * tbMeter);
            this.bmiValue = bmi.toFixed(1);

            if (bmi < 18.5) {
                this.bmiCategory = 'Kurus (Underweight)';
            } else if (bmi <= 24.9) {
                this.bmiCategory = 'Normal (Ideal)';
            } else if (bmi <= 29.9) {
                this.bmiCategory = 'Kelebihan (Overweight)';
            } else {
                this.bmiCategory = 'Obesitas';
            }
        },

        async searchIcdUtama() {
            if (!this.searchQueryUtama || this.searchQueryUtama.trim().length < 2) {
                this.searchResultsUtama = [];
                return;
            }
            try {
                const res = await axios.get('{{ route("api.icd.search") }}', {
                    params: { q: this.searchQueryUtama }
                });
                this.searchResultsUtama = res.data.data;
            } catch (err) {
                console.error('Gagal mencari ICD:', err);
            }
        },

        selectDiagnosaUtama(item) {
            this.diagnosaUtama = {
                icd_id: item.icd_id,
                kode_icd: item.kode_icd,
                nama_penyakit: item.nama_penyakit
            };
            this.searchResultsUtama = [];
            this.searchQueryUtama = '';
        },

        resetDiagnosaUtama() {
            this.diagnosaUtama = { icd_id: null, kode_icd: '', nama_penyakit: '' };
        },

        async onBabChange() {
            this.selectedBlok = '';
            this.selectedKategori = '';
            this.bloks = [];
            this.kategoris = [];
            if (!this.selectedBab) return;

            try {
                const res = await axios.get('{{ route("api.icd.hierarchy") }}', {
                    params: { type: 'blok', parent_id: this.selectedBab }
                });
                this.bloks = res.data.data;
            } catch (err) {
                console.error('Gagal mengambil Blok ICD:', err);
            }
        },

        async onBlokChange() {
            this.selectedKategori = '';
            this.kategoris = [];
            if (!this.selectedBlok) return;

            try {
                const res = await axios.get('{{ route("api.icd.hierarchy") }}', {
                    params: { type: 'kategori', parent_id: this.selectedBlok }
                });
                this.kategoris = res.data.data;
            } catch (err) {
                console.error('Gagal mengambil Kategori ICD:', err);
            }
        },

        onKategoriChange() {
            if (!this.selectedKategori) return;
            const chosen = this.kategoris.find(k => k.icd_id == this.selectedKategori);
            if (chosen) {
                this.selectDiagnosaUtama(chosen);
            }
        },

        addDiagnosaSekunder() {
            this.diagnosaSekunderList.push({
                icd_id: null,
                kode_icd: '',
                nama_penyakit: '',
                searchQuery: '',
                keterangan: '',
                searchResults: []
            });
        },

        removeDiagnosaSekunder(index) {
            this.diagnosaSekunderList.splice(index, 1);
        },

        async searchIcdSekunder(index) {
            const item = this.diagnosaSekunderList[index];
            if (!item.searchQuery || item.searchQuery.trim().length < 2) {
                item.searchResults = [];
                return;
            }
            try {
                const res = await axios.get('{{ route("api.icd.search") }}', {
                    params: { q: item.searchQuery }
                });
                item.searchResults = res.data.data;
            } catch (err) {
                console.error('Gagal mencari ICD sekunder:', err);
            }
        },

        selectDiagnosaSekunder(index, chosen) {
            const item = this.diagnosaSekunderList[index];
            item.icd_id = chosen.icd_id;
            item.kode_icd = chosen.kode_icd;
            item.nama_penyakit = chosen.nama_penyakit;
            item.searchResults = [];
            item.searchQuery = chosen.kode_icd + ' - ' + chosen.nama_penyakit;
        },

        submitForm() {
            if (!this.diagnosaUtama.icd_id) {
                medicalToast('error', 'Diagnosa Utama Wajib', 'Silakan pilih tepat satu diagnosa utama ICD-10.');
                return;
            }

            medicalConfirm(
                'Konfirmasi Penyimpanan Rekam Medis (PMK 24/2022)',
                'Apakah seluruh data pemeriksaan klinis dan diagnosa ICD-10 sudah akurat? Rekam Medis Elektronik akan dikunci secara permanen (append-only) dan status antrean pasien diubah menjadi Selesai.',
                'Ya, Kunci & Simpan',
                () => {
                    document.getElementById('formPemeriksaan').submit();
                }
            );
        }
    };
}
</script>
@endsection
