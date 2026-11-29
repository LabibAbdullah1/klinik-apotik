@extends('layouts.app')

@section('title', 'Manajemen Batch Obat & Kedaluwarsa')
@section('page_title', 'Manajemen Batch Obat Multi-ED')

@section('content')
<div class="space-y-6">
    <!-- Header & Action Bar -->
    <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-rose-950">Monitoring Batch Obat & Tanggal Kedaluwarsa</h2>
            <p class="text-xs text-slate-500">
                Setiap batch obat tercatat dengan tanggal kedaluwarsa unik untuk menjamin alokasi FEFO (First Expired, First Out).
            </p>
        </div>

        <a href="{{ route('apotek.batch.create') }}" 
           class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-sm transition flex items-center space-x-1.5 self-start md:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span>+ Penerimaan Batch Baru</span>
        </a>
    </div>

    <!-- 3-Tier Alert Cards (Aman, Waspada < 60 hari, Expired) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('apotek.batch.index', ['status' => 'aman']) }}"
           class="p-5 rounded-2xl border transition block {{ $status === 'aman' ? 'bg-emerald-100/60 border-emerald-300 ring-2 ring-emerald-500' : 'bg-white border-rose-100 hover:bg-emerald-50/30' }}">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-800">Batch Layak / Aman</span>
                    <div class="text-2xl font-bold text-emerald-950 mt-1">{{ $countAman }}</div>
                    <span class="text-[11px] text-slate-500">ED > 60 hari ke depan</span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
            </div>
        </a>

        <a href="{{ route('apotek.batch.index', ['status' => 'kritis']) }}"
           class="p-5 rounded-2xl border transition block {{ $status === 'kritis' ? 'bg-amber-100/60 border-amber-300 ring-2 ring-amber-500' : 'bg-white border-rose-100 hover:bg-amber-50/30' }}">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-800">Mendekati ED (&le; 60 Hari)</span>
                    <div class="text-2xl font-bold text-amber-950 mt-1">{{ $countKritis }}</div>
                    <span class="text-[11px] text-amber-700 font-semibold">Prioritas FEFO / Pengeluaran</span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
            </div>
        </a>

        <a href="{{ route('apotek.batch.index', ['status' => 'expired']) }}"
           class="p-5 rounded-2xl border transition block {{ $status === 'expired' ? 'bg-rose-100/60 border-rose-300 ring-2 ring-rose-500' : 'bg-white border-rose-100 hover:bg-rose-50/30' }}">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-rose-800">Kedaluwarsa (Expired)</span>
                    <div class="text-2xl font-bold text-rose-950 mt-1">{{ $countExpired }}</div>
                    <span class="text-[11px] text-rose-700 font-bold">Wajib Diblokir / Karantina</span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path>
                    </svg>
                </div>
            </div>
        </a>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-white p-5 rounded-2xl border border-rose-100 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <form method="GET" action="{{ route('apotek.batch.index') }}" class="flex flex-1 items-center gap-3">
            <input type="hidden" name="status" value="{{ $status }}">
            <div class="relative flex-1">
                <input type="text" name="q" value="{{ $search }}"
                       placeholder="Cari nomor batch atau nama obat..."
                       class="w-full px-3.5 py-2 text-xs rounded-xl border border-rose-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white">
            </div>
            <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                Cari
            </button>
            @if ($search || $status !== 'all')
                <a href="{{ route('apotek.batch.index') }}" class="px-3 py-2 bg-rose-50 hover:bg-rose-100 text-rose-900 text-xs font-semibold rounded-xl border border-rose-200 transition">
                    Reset
                </a>
            @endif
        </form>

        <div class="text-xs text-slate-500">
            Menampilkan: <strong class="text-rose-950 uppercase">{{ $status }}</strong> (Total: {{ $batches->total() }} Batch)
        </div>
    </div>

    <!-- Batch Table -->
    <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-rose-100 text-xs">
                <thead>
                    <tr class="bg-rose-50/60 text-slate-700 font-semibold text-left">
                        <th class="py-3 px-4">No. Batch</th>
                        <th class="py-3 px-4">Nama Obat</th>
                        <th class="py-3 px-4">Tanggal ED</th>
                        <th class="py-3 px-4">Sisa Hari</th>
                        <th class="py-3 px-4">Stok Sisa / Awal</th>
                        <th class="py-3 px-4">Harga Beli</th>
                        <th class="py-3 px-4">Lokasi Rak</th>
                        <th class="py-3 px-4 text-right">Status Regulasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-50">
                    @forelse ($batches as $b)
                        @php
                            $isExpired = $b->is_kedaluwarsa;
                            $isKritis = $b->is_mendekati_kedaluwarsa;
                        @endphp
                        <tr class="hover:bg-rose-50/30 transition {{ $isExpired ? 'bg-red-50/30' : ($isKritis ? 'bg-amber-50/30' : '') }}">
                            <td class="py-3 px-4 font-mono font-bold text-rose-950">{{ $b->nomor_batch }}</td>
                            <td class="py-3 px-4">
                                <span class="font-bold text-slate-900 block">{{ $b->obat->nama_obat }}</span>
                                <span class="text-[10px] text-slate-500 font-mono">{{ $b->obat->kode_obat }} ({{ $b->obat->satuan }})</span>
                            </td>
                            <td class="py-3 px-4 font-mono font-semibold {{ $isExpired ? 'text-red-700 font-bold' : ($isKritis ? 'text-amber-800' : 'text-slate-800') }}">
                                {{ $b->tanggal_kedaluwarsa?->format('d/m/Y') }}
                            </td>
                            <td class="py-3 px-4">
                                @if ($isExpired)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-red-100 text-red-800">
                                        Lewat {{ abs($b->sisa_hari) }} hari
                                    </span>
                                @elseif ($isKritis)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800 animate-pulse">
                                        ⚠️ Sisa {{ $b->sisa_hari }} hari
                                    </span>
                                @else
                                    <span class="text-slate-600 font-medium">Sisa {{ $b->sisa_hari }} hari</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-bold text-rose-950 font-mono">{{ $b->stok_sisa }}</span>
                                <span class="text-slate-400">/ {{ $b->stok_awal }} {{ $b->obat->satuan }}</span>
                            </td>
                            <td class="py-3 px-4 font-mono text-slate-700">
                                Rp {{ number_format($b->harga_beli, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-mono font-semibold bg-slate-100 px-2 py-0.5 rounded text-[11px] text-slate-700">
                                    {{ $b->lokasi_rak }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                @if ($isExpired)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-red-600 text-white shadow-xs">
                                        🚫 DIBLOKIR / KEDALUWARSA
                                    </span>
                                @elseif ($isKritis)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-500 text-white">
                                        PRIORITAS FEFO
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                        LAYAK DISERAHKAN
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-400">
                                Tidak ada data batch obat untuk kriteria status ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $batches->links() }}
        </div>
    </div>
</div>
@endsection
