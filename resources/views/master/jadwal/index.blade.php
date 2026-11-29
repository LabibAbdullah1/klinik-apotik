@extends('layouts.app')

@section('title', 'Jadwal Praktik & Kuota')
@section('page_title', 'Master Jadwal Praktik Dokter')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-rose-950">Jadwal Praktik & Kuota Pelayanan</h2>
            <p class="text-xs text-slate-500">Batas kuota harian dijaga oleh penguncian tingkat baris (pessimistic row-level lock).</p>
        </div>
        <a href="{{ route('admin.jadwal.create') }}" 
           class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 shadow-sm shadow-rose-600/20 transition">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Tambah Jadwal Baru
        </a>
    </div>

    <div class="bg-white rounded-3xl border border-rose-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-rose-100 text-xs">
                <thead>
                    <tr class="bg-rose-50/50 text-slate-600 font-semibold text-left">
                        <th class="py-3 px-4">Poli</th>
                        <th class="py-3 px-4">Dokter Bertugas</th>
                        <th class="py-3 px-4">Hari Praktik</th>
                        <th class="py-3 px-4">Jam Praktik</th>
                        <th class="py-3 px-4">Kuota Harian</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-50">
                    @forelse ($jadwals as $j)
                        <tr class="hover:bg-rose-50/30 transition">
                            <td class="py-3.5 px-4 font-bold text-rose-950">{{ $j->poli->nama_poli }}</td>
                            <td class="py-3.5 px-4 font-semibold text-slate-800">{{ $j->dokter->nama_dokter }}</td>
                            <td class="py-3.5 px-4 font-medium text-rose-900">{{ $j->hari_praktik }}</td>
                            <td class="py-3.5 px-4 font-mono text-slate-600">{{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }} WIB</td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-rose-950 text-sm">{{ $j->kuota_harian }}</span> Pasien/Hari
                            </td>
                            <td class="py-3.5 px-4">
                                @if ($j->status_jadwal === 'Aktif')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                        Aktif
                                    </span>
                                @elseif ($j->status_jadwal === 'Libur')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">
                                        Libur
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route('admin.jadwal.edit', $j) }}" 
                                   class="px-3 py-1.5 rounded-lg border border-rose-200 text-rose-800 hover:bg-rose-50 font-medium transition">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-6 text-center text-slate-400">Belum ada jadwal praktik terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
