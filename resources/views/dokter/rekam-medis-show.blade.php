@extends('layouts.app')

@section('title', 'Ringkasan Rekam Medis — ' . $pasien->nama_pasien)
@section('page_title', 'Ringkasan Riwayat Klinis (RME)')

@section('content')
<div class="space-y-6" x-data="{ showAddendumModal: false }">
    <!-- Header & Action Bar -->
    <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex items-center space-x-3">
                <h2 class="text-xl font-bold text-rose-950">Resume Medis Pasien</h2>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                    🔒 PMK 24/2022 Append-Only Record
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">
                Rekam Medis Elektronik (RME) terkunci secara permanen. Perubahan isi klinis wajib melalui lembar addendum resmi.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if ($rekamMedis->resep)
                <a href="{{ route('apotek.resep.etiket', $rekamMedis->resep) }}" 
                   class="px-3.5 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-bold rounded-xl border border-emerald-200 transition flex items-center space-x-1.5">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>Resep: {{ $rekamMedis->resep->no_resep }}</span>
                </a>
            @else
                <a href="{{ route('rekam-medis.resep.create', $rekamMedis) }}"
                   class="px-3.5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-sm transition flex items-center space-x-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Tulis Resep Obat</span>
                </a>
            @endif

            <button type="button" @click="showAddendumModal = true"
                    class="px-3.5 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-sm shadow-rose-600/20 transition flex items-center space-x-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                <span>Buat Addendum Koreksi</span>
            </button>

            <a href="{{ route('poli.antrean') }}" class="px-3.5 py-2 bg-rose-50 hover:bg-rose-100 text-rose-900 text-xs font-semibold rounded-xl border border-rose-200 transition">
                ← Kembali ke Antrean
            </a>
        </div>
    </div>

    <!-- Identity & Examination Context Banner -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Patient Info Card -->
        <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm space-y-3">
            <div class="flex items-center justify-between pb-3 border-b border-rose-100">
                <span class="text-xs font-bold uppercase tracking-wider text-rose-900">Identitas Pasien</span>
                <span class="font-mono font-bold text-xs bg-rose-50 text-rose-950 px-2 py-0.5 rounded-lg border border-rose-200">
                    {{ $pasien->no_rm }}
                </span>
            </div>

            <div class="space-y-1.5 text-xs text-slate-700">
                <div class="flex justify-between">
                    <span class="text-slate-400">Nama Pasien:</span>
                    <strong class="text-slate-900 font-semibold">{{ $pasien->nama_pasien }}</strong>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">NIK:</span>
                    <span class="font-mono font-semibold">{{ $pasien->nik }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Usia / Jenis Kelamin:</span>
                    <span>{{ $pasien->usia_tahun }} Tahun ({{ $pasien->jenis_kelamin === 'L' ? 'Laki-Laki' : 'Perempuan' }})</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Golongan Darah:</span>
                    <span class="font-bold">{{ $pasien->golongan_darah ?: '-' }}</span>
                </div>
                @if ($pasien->riwayat_alergi)
                    <div class="pt-2 border-t border-rose-100">
                        <span class="text-rose-700 font-bold block text-[11px]">⚠️ Riwayat Alergi:</span>
                        <span class="text-rose-950 font-semibold">{{ $pasien->riwayat_alergi }}</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Examination Session Card -->
        <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm space-y-3">
            <div class="flex items-center justify-between pb-3 border-b border-rose-100">
                <span class="text-xs font-bold uppercase tracking-wider text-rose-900">Metadata Pemeriksaan</span>
                <span class="text-xs text-slate-500 font-mono">{{ $rekamMedis->waktu_periksa?->format('d F Y, H:i') }} WIB</span>
            </div>

            <div class="space-y-1.5 text-xs text-slate-700">
                <div class="flex justify-between">
                    <span class="text-slate-400">Dokter Pemeriksa:</span>
                    <strong class="text-rose-950 font-semibold">{{ $rekamMedis->dokter->nama_dokter }}</strong>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Spesialisasi / SIP:</span>
                    <span>{{ $rekamMedis->dokter->spesialisasi }} | <span class="font-mono">{{ $rekamMedis->dokter->no_sip }}</span></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Poli / Klinik:</span>
                    <span class="font-bold text-slate-900">{{ $pendaftaran->jadwalPraktik->poli->nama_poli }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">No. Antrean:</span>
                    <span class="font-bold font-mono text-rose-900">#{{ $pendaftaran->nomor_antrean }}</span>
                </div>
                <div class="pt-2 border-t border-rose-100">
                    <span class="text-slate-400 block text-[11px]">Keluhan Awal Pendaftaran:</span>
                    <span class="italic text-slate-700">"{{ $pendaftaran->keluhan_awal }}"</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Tanda-Tanda Vital & Antropometri -->
    <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm">
        <div class="flex items-center space-x-2 pb-3 border-b border-rose-100 mb-4">
            <span class="w-8 h-8 rounded-xl bg-rose-100 text-rose-800 flex items-center justify-center font-bold text-sm">
                📊
            </span>
            <h3 class="text-sm font-bold text-rose-950 uppercase tracking-wider">Tanda Vital & Antropometri</h3>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            <div class="p-3.5 bg-rose-50/50 rounded-2xl border border-rose-100 text-center">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Tekanan Darah</span>
                <div class="text-base font-bold font-mono text-rose-950 mt-1">{{ $rekamMedis->tekanan_darah }}</div>
                <span class="text-[10px] text-slate-400">mmHg</span>
            </div>

            <div class="p-3.5 bg-rose-50/50 rounded-2xl border border-rose-100 text-center">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Suhu Tubuh</span>
                <div class="text-base font-bold font-mono text-rose-950 mt-1">{{ $rekamMedis->suhu_tubuh }}</div>
                <span class="text-[10px] text-slate-400">°C</span>
            </div>

            <div class="p-3.5 bg-rose-50/50 rounded-2xl border border-rose-100 text-center">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Denyut Nadi</span>
                <div class="text-base font-bold font-mono text-rose-950 mt-1">{{ $rekamMedis->nadi }}</div>
                <span class="text-[10px] text-slate-400">bpm</span>
            </div>

            <div class="p-3.5 bg-rose-50/50 rounded-2xl border border-rose-100 text-center">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Berat / Tinggi</span>
                <div class="text-base font-bold font-mono text-rose-950 mt-1">{{ $rekamMedis->berat_badan }} / {{ $rekamMedis->tinggi_badan }}</div>
                <span class="text-[10px] text-slate-400">kg / cm</span>
            </div>

            @php
                $tbMeter = $rekamMedis->tinggi_badan ? ($rekamMedis->tinggi_badan / 100) : 0;
                $bmi = ($tbMeter > 0 && $rekamMedis->berat_badan) ? round($rekamMedis->berat_badan / ($tbMeter * $tbMeter), 1) : null;
            @endphp
            <div class="p-3.5 bg-rose-50/50 rounded-2xl border border-rose-100 text-center col-span-2 md:col-span-1">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Indeks IMT (BMI)</span>
                <div class="text-base font-bold font-mono text-rose-950 mt-1">{{ $bmi ?: '-' }}</div>
                <span class="text-[10px] font-semibold text-rose-800">
                    @if ($bmi < 18.5) Kurang
                    @elseif ($bmi <= 24.9) Normal
                    @elseif ($bmi <= 29.9) Kelebihan
                    @else Obesitas
                    @endif
                </span>
            </div>
        </div>
    </div>

    <!-- Catatan SOAP Lengkap -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Subjektif & Objektif -->
        <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm space-y-4">
            <div class="flex items-center space-x-2 pb-3 border-b border-rose-100">
                <span class="w-8 h-8 rounded-xl bg-blue-100 text-blue-800 flex items-center justify-center font-bold text-sm">
                    📝
                </span>
                <h3 class="text-sm font-bold text-rose-950 uppercase tracking-wider">Subjektif & Objektif</h3>
            </div>

            <div class="space-y-4 text-xs">
                <div>
                    <span class="font-bold text-rose-950 uppercase tracking-wider text-[11px] block mb-1">[S] Anamnesis Klinis:</span>
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 text-slate-800 whitespace-pre-line leading-relaxed">
                        {{ $rekamMedis->anamnesis }}
                    </div>
                </div>

                <div>
                    <span class="font-bold text-rose-950 uppercase tracking-wider text-[11px] block mb-1">[O] Pemeriksaan Fisik:</span>
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 text-slate-800 whitespace-pre-line leading-relaxed">
                        {{ $rekamMedis->pemeriksaan_fisik }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Asesmen & Rencana (Plan) -->
        <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm space-y-4">
            <div class="flex items-center space-x-2 pb-3 border-b border-rose-100">
                <span class="w-8 h-8 rounded-xl bg-purple-100 text-purple-800 flex items-center justify-center font-bold text-sm">
                    🏷️
                </span>
                <h3 class="text-sm font-bold text-rose-950 uppercase tracking-wider">Asesmen (ICD-10) & Plan</h3>
            </div>

            <div class="space-y-4 text-xs">
                <!-- Diagnosa Utama -->
                <div>
                    <span class="font-bold text-purple-950 uppercase tracking-wider text-[11px] block mb-1">Diagnosa Utama (Primary):</span>
                    @if ($diagnosaUtama)
                        <div class="p-3 bg-purple-50 rounded-xl border border-purple-200">
                            <div class="flex items-center space-x-2">
                                <span class="font-bold font-mono text-purple-900 text-sm">{{ $diagnosaUtama->icd->kode_icd }}</span>
                                <span class="font-bold text-slate-900">{{ $diagnosaUtama->icd->nama_penyakit }}</span>
                            </div>
                            @if ($diagnosaUtama->keterangan)
                                <div class="text-[11px] text-slate-600 mt-1 italic">Keterangan: {{ $diagnosaUtama->keterangan }}</div>
                            @endif
                        </div>
                    @else
                        <div class="p-3 bg-slate-50 rounded-xl text-slate-400 italic">Belum ada diagnosa utama.</div>
                    @endif
                </div>

                <!-- Diagnosa Sekunder -->
                @if ($diagnosaSekunder->isNotEmpty())
                    <div>
                        <span class="font-bold text-slate-700 uppercase tracking-wider text-[11px] block mb-1">Diagnosa Sekunder (Komorbid):</span>
                        <div class="space-y-1.5">
                            @foreach ($diagnosaSekunder as $sec)
                                <div class="p-2.5 bg-slate-50 rounded-xl border border-slate-200 flex items-center justify-between text-xs">
                                    <div>
                                        <span class="font-mono font-bold text-slate-900">{{ $sec->icd->kode_icd }}</span> — {{ $sec->icd->nama_penyakit }}
                                        @if ($sec->keterangan)
                                            <span class="text-slate-500 italic text-[11px] block">({{ $sec->keterangan }})</span>
                                        @endif
                                    </div>
                                    <span class="text-[10px] px-2 py-0.5 rounded bg-slate-200 text-slate-700 font-semibold">Sekunder</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Tindakan & Edukasi -->
                <div class="pt-2 border-t border-rose-50 space-y-2">
                    @if ($rekamMedis->tindakan_medis)
                        <div>
                            <span class="font-bold text-emerald-900 text-[11px] block mb-0.5">[P] Tindakan Medis:</span>
                            <div class="p-2.5 bg-emerald-50/50 rounded-xl border border-emerald-100 text-slate-800">{{ $rekamMedis->tindakan_medis }}</div>
                        </div>
                    @endif

                    @if ($rekamMedis->catatan_edukasi)
                        <div>
                            <span class="font-bold text-blue-900 text-[11px] block mb-0.5">[P] Catatan Edukasi Pasien:</span>
                            <div class="p-2.5 bg-blue-50/50 rounded-xl border border-blue-100 text-slate-800">{{ $rekamMedis->catatan_edukasi }}</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Lembar Addendum Rekam Medis (PMK 24/2022) -->
    <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-rose-100">
            <div class="flex items-center space-x-2">
                <span class="w-8 h-8 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center font-bold text-sm">
                    📜
                </span>
                <div>
                    <h3 class="text-sm font-bold text-rose-950 uppercase tracking-wider">Catatan Addendum Koreksi Medis</h3>
                    <p class="text-xs text-slate-500">Setiap koreksi rekam medis tercatat secara kronologis beserta identitas dokter pemeriksa.</p>
                </div>
            </div>

            <button type="button" @click="showAddendumModal = true"
                    class="px-3.5 py-1.5 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                + Tambah Addendum
            </button>
        </div>

        <div class="space-y-3">
            @forelse ($addendums as $addendum)
                <div class="p-4 bg-amber-50/40 rounded-2xl border border-amber-200 text-xs space-y-2">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 pb-2 border-b border-amber-200/60">
                        <div class="flex items-center space-x-2">
                            <span class="font-bold text-amber-950">Addendum #{{ $addendum->addendum_id }}</span>
                            <span>•</span>
                            <span class="text-slate-600">Dokter: <strong class="text-slate-900">{{ $addendum->dokter->nama_dokter }}</strong></span>
                        </div>
                        <span class="font-mono text-slate-500 text-[11px]">{{ $addendum->waktu_addendum?->format('d/m/Y H:i:s') }} WIB</span>
                    </div>

                    <div>
                        <span class="font-bold text-amber-900 text-[11px] block">Alasan Koreksi / Pembaruan:</span>
                        <div class="font-semibold text-slate-800">{{ $addendum->alasan_koreksi }}</div>
                    </div>

                    <div>
                        <span class="font-bold text-amber-900 text-[11px] block">Catatan Klinis Tambahan:</span>
                        <div class="text-slate-700 whitespace-pre-line bg-white/70 p-3 rounded-xl border border-amber-100">{{ $addendum->catatan_koreksi }}</div>
                    </div>
                </div>
            @empty
                <div class="py-8 text-center text-slate-400 text-xs">
                    Belum ada addendum pada rekam medis ini. Rekam medis asli masih sesuai tanpa koreksi tambahan.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Modal Form Addendum -->
    <div x-show="showAddendumModal"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4"
         style="display: none;">
        
        <div @click.outside="showAddendumModal = false"
             class="bg-white rounded-3xl border border-rose-100 shadow-2xl max-w-lg w-full p-6 space-y-4">
            
            <div class="flex items-center justify-between pb-3 border-b border-rose-100">
                <div class="flex items-center space-x-2">
                    <span class="text-lg">📜</span>
                    <h4 class="text-sm font-bold text-rose-950 uppercase tracking-wider">Tambah Addendum Rekam Medis</h4>
                </div>
                <button type="button" @click="showAddendumModal = false" class="text-slate-400 hover:text-slate-600 font-bold text-lg">
                    &times;
                </button>
            </div>

            <p class="text-xs text-slate-500">
                Sesuai PMK No. 24 Tahun 2022, rekam medis asli tidak dapat diubah. Silakan catat alasan dan materi koreksi pada form ini.
            </p>

            <form action="{{ route('rekam-medis.addendum', $rekamMedis) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="alasan_koreksi" class="block text-xs font-bold text-rose-950 mb-1">
                        Alasan Koreksi Medis <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" id="alasan_koreksi" name="alasan_koreksi" required
                           placeholder="Contoh: Klarifikasi hasil lab susulan, koreksi penulisan dosis..."
                           class="w-full px-3.5 py-2 text-xs rounded-xl border border-rose-200 text-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white">
                </div>

                <div>
                    <label for="catatan_koreksi" class="block text-xs font-bold text-rose-950 mb-1">
                        Catatan Klinis Addendum / Tambahan <span class="text-rose-600">*</span>
                    </label>
                    <textarea id="catatan_koreksi" name="catatan_koreksi" rows="4" required
                              placeholder="Tuliskan materi klinis tambahan atau klarifikasi secara detail..."
                              class="w-full p-3 text-xs rounded-xl border border-rose-200 text-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white"></textarea>
                </div>

                <div class="pt-3 border-t border-rose-100 flex items-center justify-end space-x-2">
                    <button type="button" @click="showAddendumModal = false"
                            class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-5 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                        Simpan Addendum Resmi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
