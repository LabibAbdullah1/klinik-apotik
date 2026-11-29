<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Klinik') — Klinik Pratama & Apotek Nasional</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FFF5F6] text-rose-950 font-sans antialiased min-h-screen" x-data="{ sidebarOpen: false }">
    <div class="flex h-screen overflow-hidden">
        <!-- Backdrop Mobile -->
        <div x-show="sidebarOpen" 
             x-transition:enter="transition-opacity ease-linear duration-300" 
             x-transition:enter-start="opacity-0" 
             x-transition:enter-end="opacity-100" 
             x-transition:leave="transition-opacity ease-linear duration-300" 
             x-transition:leave-start="opacity-100" 
             x-transition:leave-end="opacity-0" 
             class="fixed inset-0 z-40 bg-rose-950/40 lg:hidden" 
             @click="sidebarOpen = false" 
             style="display: none;"></div>

        <!-- Sidebar Navigation -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
               class="fixed inset-y-0 left-0 z-50 w-72 bg-white border-r border-rose-100 flex flex-col transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-auto">
            
            <!-- Sidebar Header / Brand -->
            <div class="h-20 flex items-center px-6 border-b border-rose-100 bg-rose-50/50">
                <div class="w-10 h-10 rounded-xl bg-rose-600 text-white flex items-center justify-center font-bold text-lg shadow-md shadow-rose-600/20 mr-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-sm font-bold text-rose-950 leading-tight">KLINIK & APOTEK</h1>
                    <p class="text-[11px] font-semibold text-rose-600 tracking-wider uppercase">Utama Pekanbaru</p>
                </div>
            </div>

            <!-- User Role Banner in Sidebar -->
            <div class="p-4 mx-4 mt-4 rounded-2xl bg-rose-50/70 border border-rose-100">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-rose-600 text-white flex items-center justify-center font-bold text-sm shadow-sm">
                        {{ strtoupper(substr(auth()->user()->nama_lengkap ?? 'U', 0, 1)) }}
                    </div>
                    <div class="overflow-hidden">
                        <div class="text-xs font-bold text-rose-950 truncate">{{ auth()->user()->nama_lengkap }}</div>
                        <div class="inline-flex items-center px-2 py-0.5 mt-0.5 rounded-full text-[10px] font-semibold bg-rose-100 text-rose-800">
                            {{ auth()->user()->nama_peran }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto">
                {{-- 1. ADMINISTRATOR ROLE NAVIGATION --}}
                @if (auth()->user()->isAdmin())
                    <div class="text-[10px] font-bold text-rose-900/60 uppercase tracking-wider px-3 mb-2">Menu Utama</div>
                    <a href="{{ route('admin.dashboard') }}" 
                       class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-rose-600 text-white shadow-sm shadow-rose-600/20' : 'text-slate-700 hover:bg-rose-50 hover:text-rose-900' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                        </svg>
                        Dashboard Admin
                    </a>

                    <!-- Kelola Akun Staf & Hak Akses -->
                    <div class="text-[10px] font-bold text-rose-900/60 uppercase tracking-wider px-3 mt-4 mb-1">Administrasi Sistem</div>
                    <a href="{{ route('admin.user.index') }}" 
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('admin.user.*') ? 'bg-rose-100 text-rose-950 font-bold' : 'text-slate-700 hover:bg-rose-50' }}">
                        <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('admin.user.*') ? 'text-rose-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        <span>Kelola Akun Staf</span>
                    </a>

                    <div class="text-[10px] font-bold text-rose-900/60 uppercase tracking-wider px-3 mt-4 mb-1">Master Data Medis</div>
                    <a href="{{ route('admin.poli.index') }}" 
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('admin.poli.*') ? 'bg-rose-100 text-rose-950 font-bold' : 'text-slate-700 hover:bg-rose-50' }}">
                        <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('admin.poli.*') ? 'text-rose-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                        <span>Master Poli</span>
                    </a>
                    <a href="{{ route('admin.dokter.index') }}" 
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('admin.dokter.*') ? 'bg-rose-100 text-rose-950 font-bold' : 'text-slate-700 hover:bg-rose-50' }}">
                        <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('admin.dokter.*') ? 'text-rose-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <span>Master Dokter</span>
                    </a>
                    <a href="{{ route('admin.jadwal.index') }}" 
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('admin.jadwal.*') ? 'bg-rose-100 text-rose-950 font-bold' : 'text-slate-700 hover:bg-rose-50' }}">
                        <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('admin.jadwal.*') ? 'text-rose-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span>Jadwal & Kuota</span>
                    </a>

                    <div class="text-[10px] font-bold text-rose-900/60 uppercase tracking-wider px-3 mt-4 mb-1">Akses Operasional Klinik</div>
                    <a href="{{ route('pendaftaran.index') }}" 
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('pendaftaran.*') ? 'bg-rose-100 text-rose-950 font-bold' : 'text-slate-700 hover:bg-rose-50' }}">
                        <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('pendaftaran.*') ? 'text-rose-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                        <span>Antrean Loket Pendaftaran</span>
                    </a>
                    <a href="{{ route('pasien.index') }}" 
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('pasien.*') ? 'bg-rose-100 text-rose-950 font-bold' : 'text-slate-700 hover:bg-rose-50' }}">
                        <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('pasien.*') ? 'text-rose-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <span>Master Pasien</span>
                    </a>
                    <a href="{{ route('poli.antrean') }}" 
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('poli.*') || request()->routeIs('rekam-medis.*') ? 'bg-rose-100 text-rose-950 font-bold' : 'text-slate-700 hover:bg-rose-50' }}">
                        <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('poli.*') || request()->routeIs('rekam-medis.*') ? 'text-rose-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <span>Pemeriksaan Poli & RME</span>
                    </a>
                    <a href="{{ route('apotek.resep.index') }}" 
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('apotek.resep.*') ? 'bg-rose-100 text-rose-950 font-bold' : 'text-slate-700 hover:bg-rose-50' }}">
                        <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('apotek.resep.*') ? 'text-rose-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                        </svg>
                        <span>Dispensasi Resep Apotek</span>
                    </a>
                    <a href="{{ route('apotek.obat.index') }}" 
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('apotek.obat.*') ? 'bg-rose-100 text-rose-950 font-bold' : 'text-slate-700 hover:bg-rose-50' }}">
                        <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('apotek.obat.*') ? 'text-rose-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                        <span>Master Obat Farmasi</span>
                    </a>
                    <a href="{{ route('apotek.batch.index') }}" 
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('apotek.batch.*') ? 'bg-rose-100 text-rose-950 font-bold' : 'text-slate-700 hover:bg-rose-50' }}">
                        <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('apotek.batch.*') ? 'text-rose-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Monitoring Batch & ED</span>
                    </a>
                    <a href="{{ route('antrean.display') }}" target="_blank"
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium text-slate-700 hover:bg-rose-50 transition">
                        <svg class="w-4 h-4 mr-2.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        <span>Layar TV Antrean ↗</span>
                    </a>

                    <div class="text-[10px] font-bold text-rose-900/60 uppercase tracking-wider px-3 mt-4 mb-1">Laporan & Analitik</div>
                    <a href="{{ route('laporan.dashboard') }}" 
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('laporan.dashboard') ? 'bg-rose-100 text-rose-950 font-bold' : 'text-slate-700 hover:bg-rose-50' }}">
                        <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('laporan.dashboard') ? 'text-rose-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        <span>Ringkasan Eksekutif</span>
                    </a>
                    <a href="{{ route('laporan.diagnosa-icd') }}" 
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('laporan.diagnosa-icd') ? 'bg-rose-100 text-rose-950 font-bold' : 'text-slate-700 hover:bg-rose-50' }}">
                        <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('laporan.diagnosa-icd') ? 'text-rose-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                        </svg>
                        <span>Top 10 ICD-10 per Bab</span>
                    </a>
                    <a href="{{ route('laporan.kunjungan-poli') }}" 
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('laporan.kunjungan-poli') ? 'bg-rose-100 text-rose-950 font-bold' : 'text-slate-700 hover:bg-rose-50' }}">
                        <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('laporan.kunjungan-poli') ? 'text-rose-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                        <span>Kunjungan & Growth Poli</span>
                    </a>
                    <a href="{{ route('laporan.dokter-ranking') }}" 
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('laporan.dokter-ranking') ? 'bg-rose-100 text-rose-950 font-bold' : 'text-slate-700 hover:bg-rose-50' }}">
                        <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('laporan.dokter-ranking') ? 'text-rose-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                        </svg>
                        <span>Peringkat Kinerja Dokter</span>
                    </a>
                    <a href="{{ route('laporan.obat-expiring-risk') }}" 
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('laporan.obat-expiring-risk') ? 'bg-rose-100 text-rose-950 font-bold' : 'text-slate-700 hover:bg-rose-50' }}">
                        <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('laporan.obat-expiring-risk') ? 'text-rose-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Risiko Aset Obat ED</span>
                    </a>
                @endif

                {{-- 2. LOKET ROLE NAVIGATION (HANYA MUNCUL BILA BUKAN ADMIN) --}}
                @if (auth()->user()->isLoket())
                    <div class="text-[10px] font-bold text-rose-900/60 uppercase tracking-wider px-3 mb-2">Loket & Pasien</div>
                    <a href="{{ route('loket.dashboard') }}" 
                       class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('loket.dashboard') ? 'bg-rose-600 text-white shadow-sm shadow-rose-600/20' : 'text-slate-700 hover:bg-rose-50 hover:text-rose-900' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('loket.dashboard') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path>
                        </svg>
                        Dashboard Loket
                    </a>
                    <a href="{{ route('pendaftaran.index') }}" 
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('pendaftaran.*') ? 'bg-rose-100 text-rose-950 font-bold' : 'text-slate-700 hover:bg-rose-50' }}">
                        <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('pendaftaran.*') ? 'text-rose-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                        <span>Antrean Hari Ini</span>
                    </a>
                    <a href="{{ route('pasien.index') }}" 
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('pasien.*') ? 'bg-rose-100 text-rose-950 font-bold' : 'text-slate-700 hover:bg-rose-50' }}">
                        <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('pasien.*') ? 'text-rose-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <span>Master Pasien</span>
                    </a>
                    <a href="{{ route('antrean.display') }}" target="_blank"
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium text-slate-700 hover:bg-rose-50 transition">
                        <svg class="w-4 h-4 mr-2.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        <span>Layar TV Antrean ↗</span>
                    </a>
                @endif

                {{-- 3. DOKTER ROLE NAVIGATION (HANYA MUNCUL BILA BUKAN ADMIN) --}}
                @if (auth()->user()->isDokter())
                    <div class="text-[10px] font-bold text-rose-900/60 uppercase tracking-wider px-3 mb-2">Pelayanan Medis</div>
                    <a href="{{ route('dokter.dashboard') }}" 
                       class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('dokter.dashboard') ? 'bg-rose-600 text-white shadow-sm shadow-rose-600/20' : 'text-slate-700 hover:bg-rose-50 hover:text-rose-900' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('dokter.dashboard') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Dashboard Dokter
                    </a>
                    <a href="{{ route('poli.antrean') }}" 
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('poli.*') || request()->routeIs('rekam-medis.*') ? 'bg-rose-100 text-rose-950 font-bold' : 'text-slate-700 hover:bg-rose-50' }}">
                        <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('poli.*') || request()->routeIs('rekam-medis.*') ? 'text-rose-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                        </svg>
                        <span>Antrean & Periksa RME</span>
                    </a>
                @endif

                {{-- 4. APOTEKER ROLE NAVIGATION (HANYA MUNCUL BILA BUKAN ADMIN) --}}
                @if (auth()->user()->isApoteker())
                    <div class="text-[10px] font-bold text-rose-900/60 uppercase tracking-wider px-3 mb-2">Instalasi Farmasi</div>
                    <a href="{{ route('apotek.dashboard') }}" 
                       class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('apotek.dashboard') ? 'bg-rose-600 text-white shadow-sm shadow-rose-600/20' : 'text-slate-700 hover:bg-rose-50 hover:text-rose-900' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('apotek.dashboard') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                        </svg>
                        Dashboard Apotek
                    </a>
                    <a href="{{ route('apotek.resep.index') }}" 
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('apotek.resep.*') ? 'bg-rose-100 text-rose-950 font-bold' : 'text-slate-700 hover:bg-rose-50' }}">
                        <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('apotek.resep.*') ? 'text-rose-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <span>Resep & Dispensasi FEFO</span>
                    </a>
                    <a href="{{ route('apotek.obat.index') }}" 
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('apotek.obat.*') ? 'bg-rose-100 text-rose-950 font-bold' : 'text-slate-700 hover:bg-rose-50' }}">
                        <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('apotek.obat.*') ? 'text-rose-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                        <span>Master Obat</span>
                    </a>
                    <a href="{{ route('apotek.batch.index') }}" 
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('apotek.batch.*') ? 'bg-rose-100 text-rose-950 font-bold' : 'text-slate-700 hover:bg-rose-50' }}">
                        <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('apotek.batch.*') ? 'text-rose-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Batch & Kedaluwarsa</span>
                    </a>
                @endif

                {{-- 5. MANAJEMEN ROLE NAVIGATION (HANYA MUNCUL BILA BUKAN ADMIN) --}}
                @if (auth()->user()->isManajemen())
                    <div class="text-[10px] font-bold text-rose-900/60 uppercase tracking-wider px-3 mb-2">Analitik & Direksi</div>
                    <a href="{{ route('laporan.dashboard') }}" 
                       class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('laporan.dashboard') ? 'bg-rose-600 text-white shadow-sm shadow-rose-600/20' : 'text-slate-700 hover:bg-rose-50 hover:text-rose-900' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('laporan.dashboard') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        Ringkasan Eksekutif
                    </a>
                    <a href="{{ route('laporan.diagnosa-icd') }}" 
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('laporan.diagnosa-icd') ? 'bg-rose-100 text-rose-950 font-bold' : 'text-slate-700 hover:bg-rose-50' }}">
                        <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('laporan.diagnosa-icd') ? 'text-rose-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                        </svg>
                        <span>Top 10 ICD-10 per Bab</span>
                    </a>
                    <a href="{{ route('laporan.kunjungan-poli') }}" 
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('laporan.kunjungan-poli') ? 'bg-rose-100 text-rose-950 font-bold' : 'text-slate-700 hover:bg-rose-50' }}">
                        <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('laporan.kunjungan-poli') ? 'text-rose-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                        <span>Kunjungan & Growth Poli</span>
                    </a>
                    <a href="{{ route('laporan.dokter-ranking') }}" 
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('laporan.dokter-ranking') ? 'bg-rose-100 text-rose-950 font-bold' : 'text-slate-700 hover:bg-rose-50' }}">
                        <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('laporan.dokter-ranking') ? 'text-rose-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                        </svg>
                        <span>Peringkat Kinerja Dokter</span>
                    </a>
                    <a href="{{ route('laporan.obat-expiring-risk') }}" 
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('laporan.obat-expiring-risk') ? 'bg-rose-100 text-rose-950 font-bold' : 'text-slate-700 hover:bg-rose-50' }}">
                        <svg class="w-4 h-4 mr-2.5 {{ request()->routeIs('laporan.obat-expiring-risk') ? 'text-rose-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Risiko Aset Obat ED</span>
                    </a>
                @endif
            </nav>

            <!-- Logout Section -->
            <div class="p-4 border-t border-rose-100 bg-rose-50/30">
                <form id="logout-form" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="button" 
                            @click="window.medicalConfirm('Keluar Sistem', 'Apakah Anda yakin ingin mengakhiri sesi operasional ini?', 'Ya, Keluar').then((result) => { if (result.isConfirmed) document.getElementById('logout-form').submit(); })"
                            class="w-full flex items-center justify-center px-4 py-2.5 rounded-xl text-sm font-medium text-rose-800 bg-white border border-rose-200 hover:bg-rose-100 hover:text-rose-950 shadow-sm transition">
                        <svg class="w-4 h-4 mr-2 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        Keluar Aman
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Topbar Header -->
            <header class="h-20 bg-white border-b border-rose-100 flex items-center justify-between px-6 z-10">
                <div class="flex items-center space-x-4">
                    <button @click="sidebarOpen = true" class="p-2 rounded-xl text-slate-500 hover:bg-rose-50 lg:hidden">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                    <div>
                        <div class="text-sm font-bold text-rose-950">@yield('page_title', 'Halaman Utama')</div>
                        <div class="text-xs text-slate-500 flex items-center mt-0.5">
                            <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 mr-1.5 animate-pulse"></span>
                            <span>Klinik Pratama & Apotek Nasional Pekanbaru — Sistem Aktif</span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <div class="hidden sm:flex flex-col text-right">
                        <span class="text-xs font-semibold text-rose-950">{{ now()->translatedFormat('l, d F Y') }}</span>
                        <span class="text-[11px] text-slate-500">Zona Waktu: WIB (Pekanbaru)</span>
                    </div>
                    <div class="h-8 w-px bg-rose-100 hidden sm:block"></div>
                    <div class="flex items-center space-x-2">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-800 border border-rose-200">
                            {{ auth()->user()->peran }}
                        </span>
                    </div>
                </div>
            </header>

            <!-- Page Body / Workspace -->
            <main class="flex-1 overflow-y-auto p-6 md:p-8">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Toast Notifications from Flash Session -->
    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                window.medicalToast('success', 'Berhasil', '{{ session('success') }}');
            });
        </script>
    @endif
    @if (session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                window.medicalToast('error', 'Terjadi Kendala', '{{ session('error') }}');
            });
        </script>
    @endif
    @if (session('warning'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                window.medicalToast('warning', 'Peringatan', '{{ session('warning') }}');
            });
        </script>
    @endif
    @if (session('info'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                window.medicalToast('info', 'Pemberitahuan', '{{ session('info') }}');
            });
        </script>
    @endif
</body>
</html>
