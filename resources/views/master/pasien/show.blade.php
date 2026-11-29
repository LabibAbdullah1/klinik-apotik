@extends('layouts.app')

@section('title', 'Detail Pasien - ' . $pasien->nama_pasien)
@section('page_title', 'Profil & Riwayat Pasien')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center space-x-3">
            <a href="{{ route('pasien.index') }}" class="p-2 rounded-xl border border-rose-200 text-rose-800 hover:bg-white transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <div>
                <h2 class="text-lg font-bold text-rose-950">{{ $pasien->nama_pasien }}</h2>
                <div class="flex items-center space-x-2 mt-0.5">
                    <span class="font-mono text-xs font-bold text-rose-800 bg-rose-100 px-2 py-0.5 rounded">
                        {{ $pasien->no_rm }}
                    </span>
                    <span class="text-xs text-slate-500 font-mono">NIK: {{ $pasien->nik }}</span>
                </div>
            </div>
        </div>

        <div class="flex items-center space-x-2">
            <a href="{{ route('pendaftaran.create', ['pasien_id' => $pasien->pasien_id]) }}" 
               class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm transition">
                + Daftarkan ke Poli
            </a>
            <a href="{{ route('pasien.edit', $pasien) }}" 
               class="px-4 py-2 rounded-xl text-xs font-semibold text-rose-800 bg-white border border-rose-200 hover:bg-rose-50 transition">
                Edit Profil
            </a>
        </div>
    </div>

    <!-- Patient Profile Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Personal Info Card -->
        <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm space-y-3 text-xs">
            <h3 class="text-xs font-bold uppercase tracking-wider text-rose-900 border-b border-rose-100 pb-2">Informasi Demografi</h3>
            <div class="flex justify-between py-1 border-b border-rose-50">
                <span class="text-slate-500">Tanggal Lahir</span>
                <span class="font-medium text-slate-800 font-mono">{{ $pasien->tanggal_lahir?->format('d F Y') }}</span>
            </div>
            <div class="flex justify-between py-1 border-b border-rose-50">
                <span class="text-slate-500">Usia</span>
                <span class="font-bold text-rose-950">{{ $pasien->usia_tahun }} Tahun</span>
            </div>
            <div class="flex justify-between py-1 border-b border-rose-50">
                <span class="text-slate-500">Jenis Kelamin</span>
                <span class="font-medium text-slate-800">{{ $pasien->jenis_kelamin === 'L' ? 'Laki-Laki' : 'Perempuan' }}</span>
            </div>
            <div class="flex justify-between py-1 border-b border-rose-50">
                <span class="text-slate-500">Golongan Darah</span>
                <span class="font-bold text-rose-900">{{ $pasien->golongan_darah }}</span>
            </div>
            <div class="flex justify-between py-1">
                <span class="text-slate-500">Nomor Kontak</span>
                <span class="font-mono text-slate-800 font-semibold">{{ $pasien->no_hp }}</span>
            </div>
        </div>

        <!-- Address Info Card -->
        <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm space-y-3 text-xs">
            <h3 class="text-xs font-bold uppercase tracking-wider text-rose-900 border-b border-rose-100 pb-2">Alamat Domisili</h3>
            <div>
                <span class="text-slate-500 block mb-1">Alamat Jalan</span>
                <p class="font-medium text-slate-800">{{ $pasien->alamat }}</p>
            </div>
            <div class="flex justify-between py-1 border-b border-rose-50">
                <span class="text-slate-500">Kelurahan</span>
                <span class="font-medium text-slate-800">{{ $pasien->kelurahan }}</span>
            </div>
            <div class="flex justify-between py-1 border-b border-rose-50">
                <span class="text-slate-500">Kecamatan</span>
                <span class="font-medium text-slate-800">{{ $pasien->kecamatan }}</span>
            </div>
            <div class="flex justify-between py-1">
                <span class="text-slate-500">Kota</span>
                <span class="font-bold text-slate-800">{{ $pasien->kota }}</span>
            </div>
        </div>

        <!-- Clinical Safety & Allergy Card -->
        <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm space-y-3 text-xs">
            <h3 class="text-xs font-bold uppercase tracking-wider text-rose-900 border-b border-rose-100 pb-2">Keamanan Klinis Pasien</h3>
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200">
                <span class="text-[11px] font-bold text-rose-900 block mb-1">⚠️ Catatan Riwayat Alergi:</span>
                <p class="font-medium text-rose-950 text-xs">
                    {{ $pasien->riwayat_alergi ?: 'Tidak ada catatan alergi obat/makanan.' }}
                </p>
            </div>
            <div class="pt-2 text-[11px] text-slate-500">
                <p>Terdaftar sejak: <span class="font-mono">{{ $pasien->created_at?->format('d/m/Y H:i') }} WIB</span></p>
                <p class="mt-1">Total Kunjungan: <strong class="text-rose-950">{{ $pasien->pendaftaran()->count() }} Kali</strong></p>
            </div>
        </div>
    </div>

    <!-- Patient Visits History -->
    <div class="bg-white rounded-3xl border border-rose-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-base font-bold text-rose-950">Riwayat Kunjungan & Pemeriksaan Medis</h3>
                <p class="text-xs text-slate-500">Catatan riwayat kunjungan loket poli dan diagnosa klinis.</p>
            </div>
            <span class="text-xs text-slate-400">Total: {{ $riwayatKunjungan->total() }} Kunjungan</span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-rose-100 text-xs">
                <thead>
                    <tr class="bg-rose-50/50 text-slate-600 font-semibold text-left">
                        <th class="py-3 px-4">Tanggal Kunjungan</th>
                        <th class="py-3 px-4">No. Antre</th>
                        <th class="py-3 px-4">Poli Tujuan</th>
                        <th class="py-3 px-4">Dokter Bertugas</th>
                        <th class="py-3 px-4">Keluhan Awal</th>
                        <th class="py-3 px-4">Diagnosa Utama (ICD-10)</th>
                        <th class="py-3 px-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-50">
                    @forelse ($riwayatKunjungan as $rk)
                        <tr class="hover:bg-rose-50/30 transition">
                            <td class="py-3 px-4 font-mono text-slate-700 whitespace-nowrap">{{ $rk->tanggal_kunjungan?->format('d/m/Y') }}</td>
                            <td class="py-3 px-4 font-bold text-rose-950">#{{ $rk->nomor_antrean }}</td>
                            <td class="py-3 px-4 font-medium text-slate-800">{{ $rk->jadwalPraktik->poli->nama_poli }}</td>
                            <td class="py-3 px-4 text-slate-600">{{ $rk->jadwalPraktik->dokter->nama_dokter }}</td>
                            <td class="py-3 px-4 text-slate-600 max-w-xs truncate">{{ $rk->keluhan_awal }}</td>
                            <td class="py-3 px-4">
                                @if ($rk->rekamMedis && $rk->rekamMedis->diagnosaUtama)
                                    <span class="font-bold text-rose-950 font-mono">{{ $rk->rekamMedis->diagnosaUtama->icd->kode_icd }}</span> — {{ $rk->rekamMedis->diagnosaUtama->icd->nama_penyakit }}
                                @else
                                    <span class="text-slate-400 italic">Belum diperiksa</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                @if ($rk->status_pendaftaran === 'Selesai')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Selesai</span>
                                @elseif ($rk->status_pendaftaran === 'Diperiksa')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800">Diperiksa</span>
                                @elseif ($rk->status_pendaftaran === 'Menunggu')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Menunggu</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">{{ $rk->status_pendaftaran }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">Pasien ini belum memiliki riwayat kunjungan klinis.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-rose-100">
            {{ $riwayatKunjungan->links() }}
        </div>
    </div>
</div>
@endsection
