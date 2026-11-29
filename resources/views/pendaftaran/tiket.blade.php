<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tiket Antrean #{{ $pendaftaran->nomor_antrean }} — {{ $pendaftaran->pasien->nama_pasien }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @media print {
            body {
                background: white !important;
                padding: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            .ticket-card {
                border: 1px dashed #000 !important;
                box-shadow: none !important;
                width: 100% !important;
                max-width: 80mm !important;
                margin: 0 auto !important;
            }
        }
    </style>
</head>
<body class="bg-[#FFF5F6] min-h-screen font-sans text-rose-950 flex flex-col items-center justify-center p-4 sm:p-8">

    <!-- Action Buttons for Screen -->
    <div class="no-print max-w-sm w-full mb-4 flex items-center justify-between">
        <a href="{{ route('pendaftaran.index') }}" 
           class="px-4 py-2 rounded-xl text-xs font-semibold text-rose-800 bg-white border border-rose-200 hover:bg-rose-50 shadow-sm transition">
            ← Kembali ke Loket
        </a>
        <button onclick="window.print()" 
                class="px-5 py-2 rounded-xl text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 shadow-md shadow-rose-600/20 transition flex items-center">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
            </svg>
            Cetak Tiket (Print)
        </button>
    </div>

    <!-- Thermal / Standard Ticket Card -->
    <div class="ticket-card bg-white p-6 rounded-3xl border border-rose-200 shadow-xl max-w-sm w-full text-center space-y-4">
        <!-- Clinic Header -->
        <div class="border-b-2 border-dashed border-rose-200 pb-4">
            <div class="w-10 h-10 mx-auto rounded-xl bg-rose-600 text-white flex items-center justify-center font-bold text-lg mb-2 shadow-sm">
                +
            </div>
            <h1 class="text-sm font-black text-rose-950 uppercase tracking-tight">Klinik & Apotek Utama</h1>
            <p class="text-[10px] text-slate-500 font-medium">Kota Pekanbaru — Pelayanan Rawat Jalan</p>
        </div>

        <!-- Destination Clinic & Doctor -->
        <div class="py-1">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800 uppercase tracking-wider mb-1">
                {{ $pendaftaran->jadwalPraktik->poli->nama_poli }}
            </span>
            <div class="text-xs font-bold text-slate-800">{{ $pendaftaran->jadwalPraktik->dokter->nama_dokter }}</div>
            <div class="text-[10px] text-slate-400 font-mono">{{ $pendaftaran->jadwalPraktik->poli->lokasi_ruangan }}</div>
        </div>

        <!-- Queue Number (Large) -->
        <div class="bg-rose-50/70 p-4 rounded-2xl border border-rose-100">
            <span class="text-[10px] font-bold uppercase tracking-widest text-rose-700">Nomor Antrean Anda</span>
            <div class="text-5xl font-black font-mono text-rose-950 my-1">
                {{ $pendaftaran->nomor_antrean }}
            </div>
            <span class="text-[10px] text-slate-500">Silakan menunggu panggilan di ruang tunggu poli</span>
        </div>

        <!-- Patient & Registration Meta -->
        <div class="text-left text-xs space-y-1.5 border-t-2 border-dashed border-rose-200 pt-3 text-slate-600">
            <div class="flex justify-between">
                <span>Nama Pasien:</span>
                <strong class="text-rose-950 text-right">{{ $pendaftaran->pasien->nama_pasien }}</strong>
            </div>
            <div class="flex justify-between">
                <span>No. Rekam Medis:</span>
                <strong class="font-mono text-rose-900">{{ $pendaftaran->pasien->no_rm }}</strong>
            </div>
            <div class="flex justify-between">
                <span>Waktu Daftar:</span>
                <span class="font-mono">{{ $pendaftaran->waktu_daftar?->format('d/m/Y H:i') }} WIB</span>
            </div>
            <div class="flex justify-between">
                <span>Petugas Loket:</span>
                <span class="text-slate-800">{{ $pendaftaran->petugas->nama_lengkap ?? 'Loket Mandiri' }}</span>
            </div>
        </div>

        <!-- Ticket Footer Note -->
        <div class="pt-3 border-t border-rose-100 text-[10px] text-slate-400 leading-tight">
            <p>Harap simpan tiket ini hingga proses pelayanan selesai.</p>
            <p class="mt-1 font-mono">ID Pendaftaran: #{{ $pendaftaran->pendaftaran_id }}</p>
        </div>
    </div>
</body>
</html>
