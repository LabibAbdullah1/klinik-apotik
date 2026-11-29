@extends('layouts.app')

@section('title', 'Master Inventori Obat')
@section('page_title', 'Master Data Obat & Golongan')

@section('content')
<div class="space-y-6">
    <!-- Header & Action Bar -->
    <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-rose-950">Daftar Obat Apotek</h2>
            <p class="text-xs text-slate-500">
                Pengelolaan obat 5 golongan resmi Kemenkes (Bebas, Bebas Terbatas, Keras, Psikotropika, Narkotika).
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('apotek.obat.create') }}" 
               class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-sm shadow-rose-600/20 transition flex items-center space-x-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>+ Tambah Obat Baru</span>
            </a>

            <a href="{{ route('apotek.batch.create') }}" 
               class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-sm transition flex items-center space-x-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
                <span>+ Penerimaan Batch</span>
            </a>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white p-5 rounded-2xl border border-rose-100 shadow-sm">
        <form method="GET" action="{{ route('apotek.obat.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div>
                <label for="q" class="sr-only">Cari Obat</label>
                <input type="text" id="q" name="q" value="{{ $search }}"
                       placeholder="Cari nama obat, zat aktif, kode..."
                       class="w-full px-3.5 py-2 text-xs rounded-xl border border-rose-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white">
            </div>

            <div>
                <label for="golongan" class="sr-only">Filter Golongan</label>
                <select id="golongan" name="golongan" class="w-full px-3.5 py-2 text-xs rounded-xl border border-rose-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 bg-white">
                    <option value="">-- Semua Golongan --</option>
                    @foreach ($golonganOptions as $g)
                        <option value="{{ $g }}" {{ $golongan === $g ? 'selected' : '' }}>Golongan {{ $g }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center space-x-2">
                <label class="flex items-center space-x-2 cursor-pointer text-xs font-semibold text-slate-700">
                    <input type="checkbox" name="stok_menipis" value="1" {{ $stokMenipis ? 'checked' : '' }}
                           class="rounded text-rose-600 focus:ring-rose-500 border-rose-300">
                    <span>Hanya Stok Menipis</span>
                </label>
            </div>

            <div class="flex items-center space-x-2">
                <button type="submit" class="w-full px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                    Cari & Filter
                </button>
                @if ($search || $golongan || $stokMenipis)
                    <a href="{{ route('apotek.obat.index') }}" class="px-3 py-2 bg-rose-50 hover:bg-rose-100 text-rose-900 text-xs font-semibold rounded-xl border border-rose-200 transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Obat Table -->
    <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-rose-100 text-xs">
                <thead>
                    <tr class="bg-rose-50/60 text-slate-700 font-semibold text-left">
                        <th class="py-3 px-4">Kode & Nama Obat</th>
                        <th class="py-3 px-4">Zat Aktif</th>
                        <th class="py-3 px-4">Golongan</th>
                        <th class="py-3 px-4">Bentuk / Satuan</th>
                        <th class="py-3 px-4">Stok Total</th>
                        <th class="py-3 px-4">Harga Jual</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-50">
                    @forelse ($obats as $obat)
                        <tr class="hover:bg-rose-50/30 transition">
                            <td class="py-3 px-4">
                                <span class="font-bold text-rose-950 block">{{ $obat->nama_obat }}</span>
                                <span class="font-mono text-[10px] text-slate-500">{{ $obat->kode_obat }}</span>
                            </td>
                            <td class="py-3 px-4 text-slate-700">{{ $obat->zat_aktif }}</td>
                            <td class="py-3 px-4">
                                @php
                                    $badgeClass = match($obat->golongan_obat) {
                                        'Bebas' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                        'Bebas Terbatas' => 'bg-blue-100 text-blue-800 border-blue-200',
                                        'Keras' => 'bg-rose-100 text-rose-800 border-rose-200',
                                        'Psikotropika' => 'bg-purple-100 text-purple-800 border-purple-200',
                                        'Narkotika' => 'bg-red-200 text-red-900 border-red-300 font-black',
                                        default => 'bg-slate-100 text-slate-800 border-slate-200'
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold border {{ $badgeClass }}">
                                    {{ $obat->golongan_obat }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-slate-600">
                                {{ $obat->bentuk_sediaan }} ({{ $obat->satuan }})
                            </td>
                            <td class="py-3 px-4">
                                @if ($obat->stok_total <= $obat->stok_minimum)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                        ⚠️ {{ $obat->stok_total }} {{ $obat->satuan }} (Min: {{ $obat->stok_minimum }})
                                    </span>
                                @else
                                    <span class="font-bold text-slate-900">{{ $obat->stok_total }}</span> {{ $obat->satuan }}
                                @endif
                                <div class="text-[10px] text-slate-400 mt-0.5">{{ $obat->batch_count }} Batch</div>
                            </td>
                            <td class="py-3 px-4 font-mono font-semibold text-rose-950">
                                Rp {{ number_format($obat->harga_jual, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-right space-x-1.5 whitespace-nowrap">
                                <a href="{{ route('apotek.batch.create', ['obat_id' => $obat->obat_id]) }}"
                                   class="px-2.5 py-1 rounded-lg text-xs font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 transition">
                                    + Batch
                                </a>
                                <a href="{{ route('apotek.obat.edit', $obat) }}"
                                   class="px-2.5 py-1 rounded-lg text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 transition">
                                    Ubah
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                Tidak ada data obat yang sesuai dengan pencarian atau filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $obats->links() }}
        </div>
    </div>
</div>
@endsection
