<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk') — Klinik Pratama & Apotek Nasional Pekanbaru</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-rose-50/60 min-h-screen text-rose-950 font-sans antialiased flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-rose-600 text-white shadow-lg shadow-rose-600/20 mb-4">
            <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
            </svg>
        </div>
        <h1 class="text-2xl font-bold tracking-tight text-rose-950 sm:text-3xl">
            Klinik & Apotek Utama
        </h1>
        <p class="mt-1 text-sm text-rose-800 font-medium">
            Kota Pekanbaru — Sistem Informasi RME & Kefarmasian
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-xl px-4 sm:px-0">
        @yield('content')
    </div>

    <footer class="mt-10 text-center text-xs text-rose-700/80">
        <p>Standar Pelayanan Kemenkes RI: PMK No. 24/2022 (RME) & PMK No. 73/2016 (Pelayanan Kefarmasian)</p>
        <p class="mt-1">Pekanbaru, Riau &copy; {{ date('Y') }} Klinik Pratama & Apotek Nasional</p>
    </footer>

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
                window.medicalToast('error', 'Peringatan', '{{ session('error') }}');
            });
        </script>
    @endif
    @if (session('info'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                window.medicalToast('info', 'Informasi', '{{ session('info') }}');
            });
        </script>
    @endif
</body>
</html>
