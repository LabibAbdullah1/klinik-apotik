<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Display Monitor Antrean — Klinik Pratama & Apotek Nasional Pekanbaru</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800;900&family=JetBrains+Mono:wght@700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#1C050D] text-white min-h-screen font-sans flex flex-col justify-between overflow-x-hidden p-6 lg:p-8"
      x-data="{
        currentTime: '{{ now()->format('H:i:s') }}',
        currentDate: '{{ now()->translatedFormat('l, d F Y') }}',
        polis: [],
        isLoading: true,
        fetchQueues() {
            fetch('{{ route('antrean.display.api') }}')
                .then(res => res.json())
                .then(res => {
                    if (res.status === 'success') {
                        this.polis = res.data;
                        this.currentTime = res.waktu;
                        this.currentDate = res.tanggal;
                        this.isLoading = false;
                    }
                })
                .catch(() => {});
        },
        init() {
            this.fetchQueues();
            setInterval(() => this.fetchQueues(), 5000);
            setInterval(() => {
                const now = new Date();
                this.currentTime = now.toTimeString().split(' ')[0];
            }, 1000);
        }
      }">

    <!-- Top Monitor Banner -->
    <header class="flex flex-col sm:flex-row items-center justify-between pb-6 border-b border-rose-900/60 gap-4">
        <div class="flex items-center space-x-4">
            <div class="w-14 h-14 rounded-2xl bg-rose-600 text-white flex items-center justify-center font-bold text-2xl shadow-lg shadow-rose-600/30">
                +
            </div>
            <div>
                <h1 class="text-2xl font-black tracking-tight text-white uppercase">Klinik Pratama & Apotek Utama</h1>
                <p class="text-xs text-rose-300 font-semibold tracking-wider uppercase">Kota Pekanbaru — Sistem Antrean Pasien Rawat Jalan</p>
            </div>
        </div>

        <div class="text-right flex items-center space-x-6">
            <div class="hidden sm:block">
                <div class="text-sm font-semibold text-rose-200" x-text="currentDate"></div>
                <div class="text-[11px] text-rose-400">Pekanbaru, Riau (WIB)</div>
            </div>
            <div class="px-5 py-2.5 rounded-2xl bg-rose-950/80 border border-rose-800 text-rose-100 font-mono text-2xl font-bold shadow-inner" x-text="currentTime">
            </div>
        </div>
    </header>

    <!-- Clinic Queues Grid -->
    <main class="my-8 flex-1">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <template x-for="p in polis" :key="p.poli_id">
                <div class="bg-gradient-to-b from-rose-950/50 to-rose-950/20 rounded-3xl border border-rose-900/60 p-6 flex flex-col justify-between shadow-2xl backdrop-blur-sm">
                    <!-- Poli Header -->
                    <div class="border-b border-rose-900/60 pb-3 flex items-center justify-between">
                        <div>
                            <span class="inline-block px-2 py-0.5 rounded text-[11px] font-bold bg-rose-600 text-white font-mono" x-text="p.kode_poli"></span>
                            <h2 class="text-lg font-bold text-white mt-1" x-text="p.nama_poli"></h2>
                        </div>
                        <span class="text-xs text-rose-300/80 font-mono" x-text="p.lokasi_ruangan"></span>
                    </div>

                    <!-- Currently Being Examined Number -->
                    <div class="my-6 text-center">
                        <span class="text-xs font-bold uppercase tracking-widest text-emerald-400">Sedang Diperiksa</span>
                        <template x-if="p.sedang_diperiksa">
                            <div class="my-2">
                                <div class="text-7xl font-black font-mono text-white tracking-tight text-emerald-300 animate-pulse" 
                                     x-text="p.sedang_diperiksa.nomor_antrean"></div>
                                <div class="text-sm font-bold text-rose-100 truncate mt-1" x-text="p.sedang_diperiksa.nama_pasien"></div>
                                <div class="text-xs text-rose-300/70 truncate" x-text="'Dokter: ' + p.sedang_diperiksa.dokter"></div>
                            </div>
                        </template>
                        <template x-if="!p.sedang_diperiksa">
                            <div class="my-4 py-3 bg-rose-950/40 rounded-2xl border border-rose-900/40 text-xs text-rose-400">
                                Belum ada pasien di dalam bilik
                            </div>
                        </template>
                    </div>

                    <!-- Next in Line Waiting Numbers -->
                    <div class="pt-4 border-t border-rose-900/60">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-rose-300 block mb-2">Antrean Berikutnya</span>
                        <div class="flex items-center space-x-2">
                            <template x-for="item in p.antrean_berikutnya" :key="item.nomor_antrean">
                                <div class="flex-1 px-3 py-2 rounded-xl bg-rose-900/30 border border-rose-800 text-center">
                                    <div class="text-lg font-bold font-mono text-rose-200" x-text="'#' + item.nomor_antrean"></div>
                                    <div class="text-[10px] text-rose-400 truncate" x-text="item.nama_pasien"></div>
                                </div>
                            </template>
                            <template x-if="p.antrean_berikutnya.length === 0">
                                <span class="text-xs text-rose-400/60 italic">Tidak ada antrean menunggu</span>
                            </template>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </main>

    <!-- Bottom Ticker / Running Announcement -->
    <footer class="pt-4 border-t border-rose-900/60 flex items-center justify-between text-xs text-rose-300">
        <div class="flex items-center space-x-3">
            <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 font-bold text-[10px] uppercase border border-emerald-500/40 animate-pulse">
                ● Live Update
            </span>
            <p>Harap perhatikan layar monitor dan panggilan audio nomor antrean Anda. Siapkan Kartu Identitas / KTP saat dipanggil.</p>
        </div>
        <div class="hidden sm:block font-mono text-[11px] text-rose-400">
            Klinik Pratama & Apotek Nasional &copy; {{ date('Y') }}
        </div>
    </footer>
</body>
</html>
