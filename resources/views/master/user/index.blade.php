@extends('layouts.app')

@section('title', 'Kelola Akun Pengguna')
@section('page_title', 'Kelola Akun & Hak Akses Pengguna')

@section('content')
<div class="space-y-6">
    <!-- Top Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-rose-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Akun</p>
                <p class="text-2xl font-extrabold text-rose-950 mt-1">{{ $totalPengguna }}</p>
                <span class="text-[11px] text-slate-400">Seluruh staf terdaftar</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center font-bold">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-rose-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Administrator</p>
                <p class="text-2xl font-extrabold text-rose-950 mt-1">{{ $totalAdmin }}</p>
                <span class="text-[11px] text-slate-400">Pengelola sistem</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center font-bold">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
            </div>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-rose-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Dokter & Apoteker</p>
                <p class="text-2xl font-extrabold text-purple-950 mt-1">{{ $totalDokterNakes }}</p>
                <span class="text-[11px] text-purple-600 font-medium">Tenaga Kesehatan</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center font-bold">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                </svg>
            </div>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-rose-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Akun Aktif</p>
                <p class="text-2xl font-extrabold text-emerald-950 mt-1">{{ $totalAktif }}</p>
                <span class="text-[11px] text-emerald-600 font-semibold">Siap login ke sistem</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Header & Action Toolbar -->
    <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-rose-950">Daftar Akun Pengguna Staf</h2>
            <p class="text-xs text-slate-500 mt-1">Kelola hak akses 5 peran: Administrator, Loket, Dokter, Apoteker, dan Manajemen.</p>
        </div>

        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.user.create') }}" 
               class="px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-md shadow-rose-600/20 transition flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>Tambah Akun Baru</span>
            </a>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-5 rounded-3xl border border-rose-100 shadow-sm">
        <form method="GET" action="{{ route('admin.user.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
            <div class="sm:col-span-5">
                <label for="search" class="block text-xs font-semibold text-slate-600 mb-1">Cari Nama / Email</label>
                <div class="relative">
                    <input type="text" id="search" name="search" value="{{ request('search') }}" 
                           placeholder="Ketik nama staf atau alamat email..." 
                           class="w-full text-xs rounded-xl border-rose-200 focus:border-rose-500 focus:ring-rose-500 pl-9 pr-3 py-2 bg-rose-50/20">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="sm:col-span-3">
                <label for="peran" class="block text-xs font-semibold text-slate-600 mb-1">Peran (*Role*)</label>
                <select id="peran" name="peran" class="w-full text-xs rounded-xl border-rose-200 focus:border-rose-500 focus:ring-rose-500 py-2 bg-rose-50/20">
                    <option value="">-- Semua Peran --</option>
                    <option value="admin" {{ request('peran') === 'admin' ? 'selected' : '' }}>Administrator</option>
                    <option value="loket" {{ request('peran') === 'loket' ? 'selected' : '' }}>Loket Pendaftaran</option>
                    <option value="dokter" {{ request('peran') === 'dokter' ? 'selected' : '' }}>Dokter Poli</option>
                    <option value="apoteker" {{ request('peran') === 'apoteker' ? 'selected' : '' }}>Apoteker Farmasi</option>
                    <option value="manajemen" {{ request('peran') === 'manajemen' ? 'selected' : '' }}>Manajemen / Eksekutif</option>
                </select>
            </div>

            <div class="sm:col-span-2">
                <label for="status" class="block text-xs font-semibold text-slate-600 mb-1">Status Akun</label>
                <select id="status" name="status" class="w-full text-xs rounded-xl border-rose-200 focus:border-rose-500 focus:ring-rose-500 py-2 bg-rose-50/20">
                    <option value="">-- Semua --</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="sm:col-span-2 flex items-center space-x-2">
                <button type="submit" class="flex-1 py-2 px-3 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl transition shadow-sm">
                    Terapkan
                </button>
                @if (request()->hasAny(['search', 'peran', 'status']))
                    <a href="{{ route('admin.user.index') }}" class="py-2 px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- User Table Card -->
    <div class="bg-white rounded-3xl border border-rose-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-rose-100 text-xs">
                <thead>
                    <tr class="bg-rose-50/60 text-slate-700 font-semibold text-left">
                        <th class="py-3.5 px-4">Pengguna</th>
                        <th class="py-3.5 px-4">Peran (*Role*)</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">Terdaftar</th>
                        <th class="py-3.5 px-4 text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-50">
                    @forelse ($users as $user)
                        <tr class="hover:bg-rose-50/30 transition">
                            <td class="py-3.5 px-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-9 h-9 rounded-full bg-rose-600 text-white flex items-center justify-center font-bold text-xs flex-shrink-0 shadow-sm">
                                        {{ strtoupper(substr($user->nama_lengkap, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-rose-950 flex items-center space-x-1.5">
                                            <span>{{ $user->nama_lengkap }}</span>
                                            @if ($user->user_id === auth()->user()->user_id)
                                                <span class="inline-flex items-center px-1.5 py-0.2 rounded text-[10px] font-bold bg-rose-100 text-rose-800">
                                                    Anda
                                                </span>
                                            @endif
                                        </div>
                                        <div class="text-slate-500 text-[11px] font-mono">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>

                            <td class="py-3.5 px-4">
                                @php
                                    $roleBadges = [
                                        'admin' => 'bg-rose-100 text-rose-800 border-rose-200',
                                        'loket' => 'bg-blue-100 text-blue-800 border-blue-200',
                                        'dokter' => 'bg-purple-100 text-purple-800 border-purple-200',
                                        'apoteker' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                        'manajemen' => 'bg-amber-100 text-amber-800 border-amber-200',
                                    ];
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $roleBadges[$user->peran] ?? 'bg-slate-100 text-slate-800' }}">
                                    {{ $user->nama_peran }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4">
                                @if ($user->is_aktif)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-red-50 text-red-700 border border-red-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500 mr-1.5"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="py-3.5 px-4 text-slate-500">
                                {{ $user->created_at ? $user->created_at->translatedFormat('d M Y, H:i') : '-' }}
                            </td>

                            <td class="py-3.5 px-4 text-center">
                                <div class="inline-flex items-center space-x-2">
                                    <a href="{{ route('admin.user.edit', $user) }}" 
                                       class="px-2.5 py-1.5 bg-slate-100 hover:bg-rose-100 text-slate-700 hover:text-rose-900 rounded-lg font-bold text-xs transition">
                                        Ubah
                                    </a>

                                    @if ($user->user_id !== auth()->user()->user_id)
                                        <form method="POST" action="{{ route('admin.user.toggle-status', $user) }}" class="inline">
                                            @csrf
                                            <button type="submit" 
                                                    class="px-2.5 py-1.5 rounded-lg font-bold text-xs transition {{ $user->is_aktif ? 'bg-red-50 text-red-700 hover:bg-red-100' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                                                {{ $user->is_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">
                                Tidak ada akun pengguna yang sesuai dengan kriteria pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="p-4 border-t border-rose-100 bg-rose-50/20">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
