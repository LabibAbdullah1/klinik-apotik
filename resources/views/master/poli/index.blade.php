@extends('layouts.app')

@section('title', 'Master Poli Klinik')
@section('page_title', 'Master Poli Pelayanan')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-rose-950">Daftar Poli Klinik Pratama</h2>
            <p class="text-xs text-slate-500">Unit pelayanan medis rawat jalan di Klinik Utama Pekanbaru.</p>
        </div>
        <a href="{{ route('admin.poli.create') }}" 
           class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 shadow-sm shadow-rose-600/20 transition">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Tambah Poli Baru
        </a>
    </div>

    <div class="bg-white rounded-3xl border border-rose-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-rose-100 text-xs">
                <thead>
                    <tr class="bg-rose-50/50 text-slate-600 font-semibold text-left">
                        <th class="py-3 px-4">Kode Poli</th>
                        <th class="py-3 px-4">Nama Poli</th>
                        <th class="py-3 px-4">Lokasi Ruangan</th>
                        <th class="py-3 px-4">Jumlah Jadwal Dokter</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-50">
                    @forelse ($polis as $p)
                        <tr class="hover:bg-rose-50/30 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-rose-900">{{ $p->kode_poli }}</td>
                            <td class="py-3.5 px-4 font-bold text-rose-950">{{ $p->nama_poli }}</td>
                            <td class="py-3.5 px-4 text-slate-600">{{ $p->lokasi_ruangan }}</td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-slate-800">{{ $p->jadwal_praktik_count }}</span> Jadwal Aktif
                            </td>
                            <td class="py-3.5 px-4">
                                @if ($p->status_aktif)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route('admin.poli.edit', $p) }}" 
                                   class="px-3 py-1.5 rounded-lg border border-rose-200 text-rose-800 hover:bg-rose-50 font-medium transition">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-slate-400">Belum ada data poli klinis.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
