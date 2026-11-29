@extends('layouts.app')

@section('title', 'Master Data Pasien')
@section('page_title', 'Master Basis Data Pasien')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-rose-950">Master Data Pasien Terdaftar</h2>
            <p class="text-xs text-slate-500">Pencatatan identitas pasien dengan validasi NIK 16 digit & Nomor RM otomatis.</p>
        </div>
        <a href="{{ route('pasien.create') }}" 
           class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 shadow-sm shadow-rose-600/20 transition">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
            </svg>
            Pasien Baru (Daftar RM)
        </a>
    </div>

    <!-- Search Form -->
    <div class="bg-white p-4 rounded-3xl border border-rose-100 shadow-sm">
        <form method="GET" action="{{ route('pasien.index') }}" class="flex gap-2">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari berdasarkan No. RM, NIK 16 digit, Nama Pasien, atau No. HP..."
                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500 focus:outline-none">
            </div>
            <button type="submit" class="px-5 py-2.5 rounded-xl text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 transition">
                Cari
            </button>
            @if ($search)
                <a href="{{ route('pasien.index') }}" class="px-3.5 py-2.5 rounded-xl text-xs font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Patients Table -->
    <div class="bg-white rounded-3xl border border-rose-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-rose-100 text-xs">
                <thead>
                    <tr class="bg-rose-50/50 text-slate-600 font-semibold text-left">
                        <th class="py-3 px-4">No. RM</th>
                        <th class="py-3 px-4">NIK (KTP)</th>
                        <th class="py-3 px-4">Nama Lengkap</th>
                        <th class="py-3 px-4">Jenis Kelamin / Usia</th>
                        <th class="py-3 px-4">Kelurahan / Kecamatan</th>
                        <th class="py-3 px-4">No. HP</th>
                        <th class="py-3 px-4">Alergi</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-50">
                    @forelse ($pasienList as $p)
                        <tr class="hover:bg-rose-50/30 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-rose-900 text-sm">
                                <a href="{{ route('pasien.show', $p) }}" class="hover:underline">
                                    {{ $p->no_rm }}
                                </a>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-slate-700 font-semibold">{{ $p->nik }}</td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-rose-950 text-sm">{{ $p->nama_pasien }}</div>
                                <div class="text-[11px] text-slate-500 font-mono">Tgl Lahir: {{ $p->tanggal_lahir?->format('d/m/Y') }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-semibold text-slate-800">{{ $p->jenis_kelamin === 'L' ? 'Laki-Laki' : 'Perempuan' }}</span>
                                <div class="text-[11px] text-slate-500">({{ $p->usia_tahun }} Tahun)</div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">
                                <div>{{ $p->kelurahan }}</div>
                                <div class="text-[11px] text-slate-400">{{ $p->kecamatan }}, {{ $p->kota }}</div>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-slate-700">{{ $p->no_hp }}</td>
                            <td class="py-3.5 px-4">
                                @if ($p->riwayat_alergi)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800">
                                        {{ $p->riwayat_alergi }}
                                    </span>
                                @else
                                    <span class="text-slate-400 text-[11px] italic">Tidak ada</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right space-x-1 whitespace-nowrap">
                                <a href="{{ route('pendaftaran.create', ['pasien_id' => $p->pasien_id]) }}" 
                                   class="px-2.5 py-1.5 rounded-lg bg-emerald-50 text-emerald-800 hover:bg-emerald-100 font-semibold text-[11px] border border-emerald-200 transition">
                                    + Daftar Poli
                                </a>
                                <a href="{{ route('pasien.show', $p) }}" 
                                   class="px-2.5 py-1.5 rounded-lg border border-rose-200 text-rose-800 hover:bg-rose-50 font-medium text-[11px] transition">
                                    Detail
                                </a>
                                <a href="{{ route('pasien.edit', $p) }}" 
                                   class="px-2.5 py-1.5 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50 font-medium text-[11px] transition">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400">
                                @if ($search)
                                    Tidak ditemukan pasien yang sesuai dengan kata kunci "<strong>{{ $search }}</strong>".
                                @else
                                    Belum ada data pasien terdaftar.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-rose-100">
            {{ $pasienList->links() }}
        </div>
    </div>
</div>
@endsection
