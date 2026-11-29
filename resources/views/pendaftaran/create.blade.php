@extends('layouts.app')

@section('title', 'Pendaftaran Pasien ke Poli')
@section('page_title', 'Formulir Pendaftaran Loket & Antrean')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" 
     x-data="{ 
        pasienId: '{{ old('pasien_id', $selectedPasien->pasien_id ?? '') }}',
        pasienNama: '{{ old('pasien_nama', $selectedPasien->nama_pasien ?? '') }}',
        pasienRm: '{{ old('pasien_rm', $selectedPasien->no_rm ?? '') }}',
        pasienNik: '{{ old('pasien_nik', $selectedPasien->nik ?? '') }}',
        pasienAlergi: '{{ old('pasien_alergi', $selectedPasien->riwayat_alergi ?? '') }}',
        searchQuery: '',
        searchResults: [],
        isSearching: false,
        searchPasien() {
            if (this.searchQuery.length < 2) {
                this.searchResults = [];
                return;
            }
            this.isSearching = true;
            fetch('{{ route('pendaftaran.search-pasien-api') }}?q=' + encodeURIComponent(this.searchQuery))
                .then(res => res.json())
                .then(data => {
                    this.searchResults = data;
                    this.isSearching = false;
                })
                .catch(() => { this.isSearching = false; });
        },
        selectPasien(p) {
            this.pasienId = p.pasien_id;
            this.pasienNama = p.nama_pasien;
            this.pasienRm = p.no_rm;
            this.pasienNik = p.nik;
            this.pasienAlergi = p.riwayat_alergi || 'Tidak ada catatan';
            this.searchQuery = '';
            this.searchResults = [];
        }
     }">

    <div class="flex items-center space-x-3 mb-2">
        <a href="{{ route('pendaftaran.index') }}" class="p-2 rounded-xl border border-rose-200 text-rose-800 hover:bg-white transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
        </a>
        <div>
            <h2 class="text-lg font-bold text-rose-950">Pendaftaran Antrean Pasien Rawat Jalan</h2>
            <p class="text-xs text-slate-500">Pilih pasien dan jadwal praktik aktif. Kuota otomatis dikunci.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('pendaftaran.store') }}" class="space-y-6">
        @csrf

        <!-- 1. Pasien Selection Card -->
        <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-rose-100 pb-3">
                <h3 class="text-sm font-bold text-rose-950 uppercase tracking-wider flex items-center">
                    <span class="w-6 h-6 rounded-full bg-rose-600 text-white flex items-center justify-center text-xs mr-2 font-mono">1</span>
                    Identitas Pasien
                </h3>
                <a href="{{ route('pasien.create') }}" target="_blank" 
                   class="text-xs text-rose-700 hover:underline font-semibold">
                    + Pasien Belum Terdaftar? Buat RM Baru
                </a>
            </div>

            <input type="hidden" name="pasien_id" :value="pasienId">
            @error('pasien_id') <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p> @enderror

            <!-- Selected Patient Active Card -->
            <template x-if="pasienId">
                <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200 flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold text-sm shadow-sm">
                            ✓
                        </div>
                        <div>
                            <div class="font-bold text-rose-950 text-sm" x-text="pasienNama"></div>
                            <div class="text-xs text-slate-600">
                                No. RM: <strong class="font-mono text-emerald-800" x-text="pasienRm"></strong> | 
                                NIK: <span class="font-mono" x-text="pasienNik"></span>
                            </div>
                        </div>
                    </div>
                    <button type="button" @click="pasienId = ''; pasienNama = ''; pasienRm = '';" 
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold text-rose-700 bg-white border border-rose-200 hover:bg-rose-50 transition">
                        Ganti Pasien
                    </button>
                </div>
            </template>

            <!-- Search Patient Input if not selected -->
            <div x-show="!pasienId" class="relative">
                <label class="block text-xs font-semibold text-rose-950 mb-1">
                    Cari Pasien (Ketik Nama / No. RM / NIK)
                </label>
                <div class="relative">
                    <input type="text" x-model="searchQuery" @input.debounce.300ms="searchPasien()"
                        placeholder="Contoh: Budi Santoso atau RM-2026-00001..."
                        class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">
                    <div x-show="isSearching" class="absolute right-3 top-2.5 text-xs text-slate-400">
                        Mencari...
                    </div>
                </div>

                <!-- Autocomplete Dropdown -->
                <div x-show="searchResults.length > 0" 
                     class="absolute z-30 mt-1 w-full bg-white rounded-2xl border border-rose-100 shadow-xl overflow-hidden max-h-60 overflow-y-auto divide-y divide-rose-50">
                    <template x-for="p in searchResults" :key="p.pasien_id">
                        <div @click="selectPasien(p)" class="p-3 hover:bg-rose-50/60 cursor-pointer transition flex items-center justify-between text-xs">
                            <div>
                                <div class="font-bold text-rose-950" x-text="p.nama_pasien"></div>
                                <div class="text-[11px] text-slate-500">
                                    No. RM: <strong class="font-mono text-rose-900" x-text="p.no_rm"></strong> | NIK: <span class="font-mono" x-text="p.nik"></span>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded bg-rose-100 text-rose-900 font-semibold text-[10px]">
                                Pilih Pasien
                            </span>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- 2. Jadwal & Kuota Selection -->
        <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm space-y-4">
            <div class="border-b border-rose-100 pb-3 flex items-center justify-between">
                <h3 class="text-sm font-bold text-rose-950 uppercase tracking-wider flex items-center">
                    <span class="w-6 h-6 rounded-full bg-rose-600 text-white flex items-center justify-center text-xs mr-2 font-mono">2</span>
                    Pilih Jadwal Poli & Dokter
                </h3>
                <span class="text-xs text-rose-800 font-medium">Sistem Kuota Terproteksi Concurrency</span>
            </div>

            <div>
                <label for="tanggal_kunjungan" class="block text-xs font-semibold text-rose-950 mb-1">
                    Tanggal Kunjungan <span class="text-rose-600">*</span>
                </label>
                <input type="date" id="tanggal_kunjungan" name="tanggal_kunjungan" value="{{ old('tanggal_kunjungan', date('Y-m-d')) }}" required min="{{ date('Y-m-d') }}"
                    class="w-full sm:w-64 px-3.5 py-2 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none font-mono">
                @error('tanggal_kunjungan') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2.5 pt-2">
                <label class="block text-xs font-semibold text-rose-950">Jadwal Praktik Aktif Hari Ini:</label>
                @error('jadwal_id') <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p> @enderror

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @foreach ($jadwals as $j)
                        <label class="relative flex items-start p-4 rounded-2xl border transition cursor-pointer {{ $j->sisa_kuota > 0 ? 'border-rose-200 hover:border-rose-400 bg-white' : 'border-slate-200 bg-slate-50 opacity-60 cursor-not-allowed' }}">
                            <input type="radio" name="jadwal_id" value="{{ $j->jadwal_id }}" 
                                {{ old('jadwal_id') == $j->jadwal_id ? 'checked' : '' }}
                                {{ $j->sisa_kuota <= 0 ? 'disabled' : '' }}
                                class="h-4 w-4 text-rose-600 focus:ring-rose-500 border-rose-300 mt-1 mr-3">
                            
                            <div class="flex-1 text-xs">
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-rose-950 text-sm">{{ $j->poli->nama_poli }}</span>
                                    @if ($j->sisa_kuota > 0)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                            Sisa: {{ $j->sisa_kuota }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800">
                                            KUOTA PENUH
                                        </span>
                                    @endif
                                </div>
                                <div class="text-slate-700 font-medium mt-0.5">{{ $j->dokter->nama_dokter }}</div>
                                <div class="text-slate-500 text-[11px] mt-1 flex items-center justify-between">
                                    <span>Jam: <strong class="font-mono text-slate-700">{{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }} WIB</strong></span>
                                    <span>Maks: {{ $j->kuota_harian }}/hari</span>
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- 3. Keluhan Pasien -->
        <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm space-y-4">
            <div class="border-b border-rose-100 pb-3">
                <h3 class="text-sm font-bold text-rose-950 uppercase tracking-wider flex items-center">
                    <span class="w-6 h-6 rounded-full bg-rose-600 text-white flex items-center justify-center text-xs mr-2 font-mono">3</span>
                    Keluhan Awal Pasien
                </h3>
            </div>

            <div>
                <label for="keluhan_awal" class="block text-xs font-semibold text-rose-950 mb-1">
                    Keluhan Utama / Alasan Kunjungan <span class="text-rose-600">*</span>
                </label>
                <textarea id="keluhan_awal" name="keluhan_awal" rows="3" required placeholder="Contoh: Demam tinggi 2 hari, sakit tenggorokan, dan batuk kering..."
                    class="w-full px-3.5 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">{{ old('keluhan_awal') }}</textarea>
                @error('keluhan_awal') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-end space-x-3">
            <a href="{{ route('pendaftaran.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-medium text-slate-700 hover:bg-slate-50 transition">
                Batal
            </a>
            <button type="submit" 
                :disabled="!pasienId"
                class="px-6 py-3 rounded-xl text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 disabled:opacity-50 disabled:cursor-not-allowed shadow-md shadow-rose-600/20 transition flex items-center">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Proses Pendaftaran & Terbitkan Nomor Antrean
            </button>
        </div>
    </form>
</div>
@endsection
