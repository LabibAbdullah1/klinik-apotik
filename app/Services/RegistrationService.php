<?php

namespace App\Services;

use App\Exceptions\QuotaExceededException;
use App\Models\JadwalPraktik;
use App\Models\Pendaftaran;
use Illuminate\Support\Facades\DB;
use Throwable;

class RegistrationService
{
    /**
     * Register a patient to a doctor's schedule with atomic row-level locking.
     * Prevents race conditions when 2 officers compete for the last available quota.
     *
     * @throws QuotaExceededException
     * @throws Throwable
     */
    public function registerPatient(
        int $pasienId,
        int $jadwalId,
        int $petugasId,
        string $tanggal,
        string $keluhan
    ): Pendaftaran {
        try {
            // First attempt: invoke Stored Procedure sp_daftar_pasien directly
            DB::statement('CALL sp_daftar_pasien(?, ?, ?, ?, ?, @no_antrean, @pendaftaran_id)', [
                $pasienId,
                $jadwalId,
                $petugasId,
                $tanggal,
                $keluhan,
            ]);

            $result = DB::select('SELECT @no_antrean AS no_antrean, @pendaftaran_id AS pendaftaran_id');
            $pendaftaranId = $result[0]->pendaftaran_id ?? null;

            if ($pendaftaranId) {
                return Pendaftaran::with(['pasien', 'jadwalPraktik.poli', 'jadwalPraktik.dokter'])->findOrFail($pendaftaranId);
            }
        } catch (Throwable $e) {
            $message = $e->getMessage();
            if (str_contains($message, 'KUOTA PENUH') || str_contains($message, '45000')) {
                throw new QuotaExceededException('KUOTA PENUH: Kuota harian dokter pada tanggal tersebut telah habis.');
            }

            // Fallback to Eloquent Pessimistic Locking Transaction
            return $this->registerViaPessimisticLock($pasienId, $jadwalId, $petugasId, $tanggal, $keluhan);
        }

        return $this->registerViaPessimisticLock($pasienId, $jadwalId, $petugasId, $tanggal, $keluhan);
    }

    /**
     * Fallback / Direct Pessimistic Locking Implementation (SELECT ... FOR UPDATE)
     *
     * @throws QuotaExceededException
     */
    public function registerViaPessimisticLock(
        int $pasienId,
        int $jadwalId,
        int $petugasId,
        string $tanggal,
        string $keluhan
    ): Pendaftaran {
        return DB::transaction(function () use ($pasienId, $jadwalId, $petugasId, $tanggal, $keluhan): Pendaftaran {
            $jadwal = JadwalPraktik::where('jadwal_id', $jadwalId)
                ->lockForUpdate()
                ->first();

            if (! $jadwal || $jadwal->status_jadwal !== 'Aktif') {
                throw new QuotaExceededException('Jadwal praktik dokter tidak aktif atau sedang libur.');
            }

            $currentActiveCount = Pendaftaran::where('jadwal_id', $jadwalId)
                ->whereDate('tanggal_kunjungan', $tanggal)
                ->whereNotIn('status_pendaftaran', ['Batal', 'Batal_Otomatis'])
                ->count();

            if ($currentActiveCount >= $jadwal->kuota_harian) {
                throw new QuotaExceededException('KUOTA PENUH: Kuota harian dokter pada tanggal tersebut telah habis.');
            }

            $maxAntrean = Pendaftaran::where('jadwal_id', $jadwalId)
                ->whereDate('tanggal_kunjungan', $tanggal)
                ->max('nomor_antrean') ?? 0;

            $nextAntrean = $maxAntrean + 1;

            $pendaftaran = Pendaftaran::create([
                'pasien_id' => $pasienId,
                'jadwal_id' => $jadwalId,
                'petugas_user_id' => $petugasId,
                'tanggal_kunjungan' => $tanggal,
                'nomor_antrean' => $nextAntrean,
                'keluhan_awal' => $keluhan,
                'status_pendaftaran' => 'Menunggu',
                'waktu_daftar' => now(),
            ]);

            return $pendaftaran->load(['pasien', 'jadwalPraktik.poli', 'jadwalPraktik.dokter']);
        });
    }

    /**
     * Get remaining quota for a given schedule on a specific date
     */
    public function getSisaKuota(int $jadwalId, ?string $tanggal = null): int
    {
        $tanggal = $tanggal ?: today()->toDateString();

        $jadwal = JadwalPraktik::find($jadwalId);
        if (! $jadwal || $jadwal->status_jadwal !== 'Aktif') {
            return 0;
        }

        $activeCount = Pendaftaran::where('jadwal_id', $jadwalId)
            ->whereDate('tanggal_kunjungan', $tanggal)
            ->whereNotIn('status_pendaftaran', ['Batal', 'Batal_Otomatis'])
            ->count();

        return max(0, $jadwal->kuota_harian - $activeCount);
    }
}
