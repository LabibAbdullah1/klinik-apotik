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
                <div class="text-[10px] font-bold text-rose-900/60 uppercase tracking-wider px-3 mb-2">Menu Utama</div>

                {{-- Admin Navigation --}}
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" 
                       class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-rose-600 text-white shadow-sm shadow-rose-600/20' : 'text-slate-700 hover:bg-rose-50 hover:text-rose-900' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                        </svg>
                        Dashboard Admin
                    </a>

                    <div class="text-[10px] font-bold text-rose-900/60 uppercase tracking-wider px-3 mt-4 mb-1">Master Data</div>
                    <a href="{{ route('admin.poli.index') }}" 
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('admin.poli.*') ? 'bg-rose-100 text-rose-950 font-bold' : 'text-slate-700 hover:bg-rose-50' }}">
                        <span>🏛️ Master Poli</span>
                    </a>
                    <a href="{{ route('admin.dokter.index') }}" 
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('admin.dokter.*') ? 'bg-rose-100 text-rose-950 font-bold' : 'text-slate-700 hover:bg-rose-50' }}">
                        <span>👨‍⚕️ Master Dokter</span>
                    </a>
                    <a href="{{ route('admin.jadwal.index') }}" 
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('admin.jadwal.*') ? 'bg-rose-100 text-rose-950 font-bold' : 'text-slate-700 hover:bg-rose-50' }}">
                        <span>📅 Jadwal & Kuota</span>
                    </a>
                @endif

                {{-- Loket Navigation --}}
                @if (auth()->user()->hasRole(['admin', 'loket']))
                    <div class="text-[10px] font-bold text-rose-900/60 uppercase tracking-wider px-3 mt-4 mb-1">Loket & Pasien</div>
                    <a href="{{ route('loket.dashboard') }}" 
                       class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('loket.dashboard') ? 'bg-rose-600 text-white shadow-sm shadow-rose-600/20' : 'text-slate-700 hover:bg-rose-50 hover:text-rose-900' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('loket.dashboard') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path>
                        </svg>
                        Dashboard Loket
                    </a>
                    <a href="{{ route('pendaftaran.index') }}" 
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('pendaftaran.*') ? 'bg-rose-100 text-rose-950 font-bold' : 'text-slate-700 hover:bg-rose-50' }}">
                        <span>🎫 Antrean Hari Ini</span>
                    </a>
                    <a href="{{ route('pasien.index') }}" 
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('pasien.*') ? 'bg-rose-100 text-rose-950 font-bold' : 'text-slate-700 hover:bg-rose-50' }}">
                        <span>👥 Master Pasien</span>
                    </a>
                    <a href="{{ route('antrean.display') }}" target="_blank"
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium text-slate-700 hover:bg-rose-50 transition">
                        <span>📺 Layar TV Antrean ↗</span>
                    </a>
                @endif

                {{-- Dokter Navigation --}}
                @if (auth()->user()->hasRole(['admin', 'dokter']))
                    <div class="text-[10px] font-bold text-rose-900/60 uppercase tracking-wider px-3 mt-4 mb-1">Pelayanan Medis</div>
                    <a href="{{ route('dokter.dashboard') }}" 
                       class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('dokter.dashboard') ? 'bg-rose-600 text-white shadow-sm shadow-rose-600/20' : 'text-slate-700 hover:bg-rose-50 hover:text-rose-900' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('dokter.dashboard') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Dashboard Dokter
                    </a>
                    <a href="{{ route('poli.antrean') }}" 
                       class="flex items-center px-3.5 py-2 rounded-xl text-xs font-medium transition {{ request()->routeIs('poli.*') || request()->routeIs('rekam-medis.*') ? 'bg-rose-100 text-rose-950 font-bold' : 'text-slate-700 hover:bg-rose-50' }}">
                        <span>🩺 Antrean & Periksa RME</span>
                    </a>
                @endif

                {{-- Apoteker Navigation --}}
                @if (auth()->user()->hasRole(['admin', 'apoteker']))
                    <div class="text-[10px] font-bold text-rose-900/60 uppercase tracking-wider px-3 mt-4 mb-1">Farmasi</div>
                    <a href="{{ route('apotek.dashboard') }}" 
                       class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('apotek.*') ? 'bg-rose-600 text-white shadow-sm shadow-rose-600/20' : 'text-slate-700 hover:bg-rose-50 hover:text-rose-900' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('apotek.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                        </svg>
                        Apotek & Batch FEFO
                    </a>
                @endif

                {{-- Manajemen Navigation --}}
                @if (auth()->user()->hasRole(['admin', 'manajemen']))
                    <div class="text-[10px] font-bold text-rose-900/60 uppercase tracking-wider px-3 mt-4 mb-1">Analitik & Direksi</div>
                    <a href="{{ route('laporan.dashboard') }}" 
                       class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('laporan.*') ? 'bg-rose-600 text-white shadow-sm shadow-rose-600/20' : 'text-slate-700 hover:bg-rose-50 hover:text-rose-900' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('laporan.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        Laporan Analitik (Masked)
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
