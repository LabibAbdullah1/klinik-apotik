@extends('layouts.app')

@section('title', 'Master Data Dokter')
@section('page_title', 'Master Dokter Praktik')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-rose-950">Daftar Dokter Praktik & Izin Klinis</h2>
            <p class="text-xs text-slate-500">Tenaga medis dengan Surat Tanda Registrasi (STR) & SIP resmi Dinkes Kota Pekanbaru.</p>
        </div>
        <a href="{{ route('admin.dokter.create') }}" 
           class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 shadow-sm shadow-rose-600/20 transition">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Tambah Dokter Baru
        </a>
    </div>

    <div class="bg-white rounded-3xl border border-rose-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-rose-100 text-xs">
                <thead>
                    <tr class="bg-rose-50/50 text-slate-600 font-semibold text-left">
                        <th class="py-3 px-4">Nama Lengkap & Spesialisasi</th>
                        <th class="py-3 px-4">Nomor SIP (Dinkes Pekanbaru)</th>
                        <th class="py-3 px-4">Nomor STR Kemenkes</th>
                        <th class="py-3 px-4">Kontak Telepon</th>
                        <th class="py-3 px-4">Akun Login</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-50">
                    @forelse ($dokters as $d)
                        <tr class="hover:bg-rose-50/30 transition">
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-rose-950 text-sm">{{ $d->nama_dokter }}</div>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-rose-100 text-rose-800 mt-0.5">
                                    {{ $d->spesialisasi }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 font-mono font-semibold text-slate-700">{{ $d->no_sip }}</td>
                            <td class="py-3.5 px-4 font-mono text-slate-500">{{ $d->no_str }}</td>
                            <td class="py-3.5 px-4 text-slate-600 font-mono">{{ $d->no_telepon }}</td>
                            <td class="py-3.5 px-4">
                                @if ($d->user)
                                    <span class="text-slate-800 font-medium">{{ $d->user->email }}</span>
                                @else
                                    <span class="text-slate-400 italic">Belum terhubung akun</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                @if ($d->status_aktif)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">
                                        Cuti/Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route('admin.dokter.edit', $d) }}" 
                                   class="px-3 py-1.5 rounded-lg border border-rose-200 text-rose-800 hover:bg-rose-50 font-medium transition">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-6 text-center text-slate-400">Belum ada data dokter terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
