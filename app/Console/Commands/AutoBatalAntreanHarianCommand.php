<?php

namespace App\Console\Commands;

use App\Models\AuditLogAktivitas;
use App\Models\Pendaftaran;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AutoBatalAntreanHarianCommand extends Command
{
    /**
     * Nama dan signature perintah console artisan.
     *
     * @var string
     */
    protected $signature = 'klinik:batal-antrean-harian {--tanggal= : Tanggal target pembatalan antrean (default: hari ini)}';

    /**
     * Deskripsi perintah console.
     *
     * @var string
     */
    protected $description = 'Otomatis membatalkan antrean pasien berstatus Menunggu yang tidak hadir hingga akhir hari menjadi Batal_Otomatis';

    /**
     * Eksekusi perintah console.
     */
    public function handle(): int
    {
        $targetTanggal = $this->option('tanggal') ?: Carbon::today()->toDateString();

        $this->info("Menjalankan pemeriksaan antrean kedaluwarsa untuk tanggal: {$targetTanggal}...");

        $affected = DB::transaction(function () use ($targetTanggal): int {
            $antreanMenunggu = Pendaftaran::query()
                ->where('tanggal_kunjungan', '<=', $targetTanggal)
                ->where('status_pendaftaran', 'Menunggu')
                ->get();

            $count = $antreanMenunggu->count();

            if ($count === 0) {
                return 0;
            }

            Pendaftaran::query()
                ->where('tanggal_kunjungan', '<=', $targetTanggal)
                ->where('status_pendaftaran', 'Menunggu')
                ->update([
                    'status_pendaftaran' => 'Batal_Otomatis',
                ]);

            AuditLogAktivitas::create([
                'waktu_log' => now(),
                'nama_tabel' => 'pendaftaran',
                'aksi' => 'UPDATE',
                'record_id' => 'BATCH_SCHEDULER',
                'user_db' => 'CONSOLE_SCHEDULER',
                'keterangan' => "Artisan scheduler akhir hari membatalkan {$count} antrean pasien berstatus Menunggu pada tanggal {$targetTanggal}.",
            ]);

            return $count;
        });

        if ($affected > 0) {
            $this->info("Berhasil membatalkan {$affected} antrean pasien menjadi 'Batal_Otomatis' dan log audit tercatat.");
        } else {
            $this->comment('Tidak ditemukan antrean berstatus Menunggu yang perlu dibatalkan.');
        }

        return Command::SUCCESS;
    }
}
