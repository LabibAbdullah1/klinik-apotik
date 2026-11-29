<?php

namespace App\Services;

use App\Exceptions\PharmacyException;
use App\Models\AuditLogAktivitas;
use App\Models\Obat;
use App\Models\ObatBatch;
use App\Models\RekamMedis;
use App\Models\Resep;
use App\Models\ResepDetail;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PharmacyService
{
    /**
     * Menghasilkan nomor resep otomatis berformat: RSP-YYYYMMDD-XXXX
     */
    public function generateNomorResep(): string
    {
        $prefix = 'RSP-'.date('Ymd').'-';

        $lastResep = Resep::query()
            ->where('no_resep', 'LIKE', "{$prefix}%")
            ->orderBy('resep_id', 'desc')
            ->first();

        if ($lastResep) {
            $lastSequence = (int) substr($lastResep->no_resep, -4);
            $newSequence = $lastSequence + 1;
        } else {
            $newSequence = 1;
        }

        return $prefix.str_pad((string) $newSequence, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Menyimpan resep baru dari dokter hasil pemeriksaan poli.
     *
     * @param  array<int, array{
     *     obat_id: int,
     *     jumlah_diminta: int,
     *     aturan_pakai: string,
     *     catatan_racikan?: string|null
     * }>  $items
     *
     * @throws PharmacyException
     */
    public function createResep(int $rekamMedisId, array $items): Resep
    {
        if (empty($items)) {
            throw new PharmacyException('Resep wajib memiliki minimal satu obat yang diresepkan.');
        }

        return DB::transaction(function () use ($rekamMedisId, $items): Resep {
            $rekamMedis = RekamMedis::find($rekamMedisId);
            if (! $rekamMedis) {
                throw new PharmacyException("Data rekam medis #{$rekamMedisId} tidak ditemukan.");
            }

            if ($rekamMedis->resep()->exists()) {
                throw new PharmacyException("Rekam medis #{$rekamMedisId} sudah memiliki resep obat terkait.");
            }

            $noResep = $this->generateNomorResep();

            $resep = Resep::create([
                'rekam_medis_id' => $rekamMedisId,
                'no_resep' => $noResep,
                'tanggal_resep' => now(),
                'status_resep' => 'Menunggu_Obat',
            ]);

            foreach ($items as $item) {
                $obatId = (int) $item['obat_id'];
                $jumlah = (int) $item['jumlah_diminta'];
                $aturan = trim($item['aturan_pakai']);
                $catatan = isset($item['catatan_racikan']) ? trim($item['catatan_racikan']) : null;

                if ($jumlah <= 0) {
                    throw new PharmacyException('Jumlah obat yang diresepkan harus minimal 1 unit.');
                }

                ResepDetail::create([
                    'resep_id' => $resep->resep_id,
                    'obat_id' => $obatId,
                    'jumlah_diminta' => $jumlah,
                    'aturan_pakai' => $aturan,
                    'catatan_racikan' => $catatan,
                ]);
            }

            AuditLogAktivitas::create([
                'waktu_log' => now(),
                'nama_tabel' => 'resep',
                'aksi' => 'INSERT',
                'record_id' => (string) $resep->resep_id,
                'user_db' => Auth::user()?->email ?? 'system',
                'keterangan' => "Pembuatan resep {$noResep} dari bilik pemeriksaan RME #{$rekamMedisId}.",
            ]);

            return $resep->load(['detail.obat', 'rekamMedis.pendaftaran.pasien']);
        });
    }

    /**
     * Menerima dan mencatat batch obat baru masuk ke inventori farmasi.
     * Trigger database otomatis memperbarui obat.stok_total.
     *
     * @param  array{
     *     obat_id: int,
     *     nomor_batch: string,
     *     tanggal_produksi: string,
     *     tanggal_kedaluwarsa: string,
     *     stok_awal: int,
     *     harga_beli: float|string,
     *     lokasi_rak: string
     * }  $data
     */
    public function createBatch(array $data): ObatBatch
    {
        return DB::transaction(function () use ($data): ObatBatch {
            $batch = ObatBatch::create([
                'obat_id' => (int) $data['obat_id'],
                'nomor_batch' => strtoupper(trim($data['nomor_batch'])),
                'tanggal_produksi' => $data['tanggal_produksi'],
                'tanggal_kedaluwarsa' => $data['tanggal_kedaluwarsa'],
                'stok_awal' => (int) $data['stok_awal'],
                'stok_sisa' => (int) $data['stok_awal'],
                'harga_beli' => $data['harga_beli'],
                'lokasi_rak' => strtoupper(trim($data['lokasi_rak'])),
            ]);

            return $batch->load('obat');
        });
    }

    /**
     * Eksekusi penyerahan obat resep berbasis algoritma FEFO Multi-Batch.
     * Memanggil Stored Procedure sp_serahkan_resep_fefo di MySQL.
     *
     * @throws PharmacyException
     */
    public function dispenseFefo(Resep $resep, int $apotekerId): Resep
    {
        if ($resep->status_resep !== 'Menunggu_Obat') {
            throw new PharmacyException("Resep {$resep->no_resep} sudah berstatus {$resep->status_resep} dan tidak dapat diserahkan kembali.");
        }

        try {
            DB::statement('CALL sp_serahkan_resep_fefo(?, ?)', [
                $resep->resep_id,
                $apotekerId,
            ]);

            AuditLogAktivitas::create([
                'waktu_log' => now(),
                'nama_tabel' => 'resep',
                'aksi' => 'UPDATE',
                'record_id' => (string) $resep->resep_id,
                'user_db' => Auth::user()?->email ?? 'system',
                'keterangan' => "Dispensasi obat FEFO selesai untuk resep {$resep->no_resep} oleh apoteker ID #{$apotekerId}.",
            ]);

            return $resep->fresh([
                'detail.obat',
                'detail.penyerahanBatch.batch',
                'apoteker',
                'rekamMedis.pendaftaran.pasien',
                'rekamMedis.dokter',
            ]);
        } catch (QueryException|Exception $e) {
            $rawMsg = $e->getMessage();

            if (str_contains($rawMsg, 'STOK TIDAK MENCUKUPI')) {
                throw new PharmacyException('STOK TIDAK MENCUKUPI: Stok obat layak pakai (belum kedaluwarsa) tidak mencukupi untuk memenuhi resep ini.');
            }

            if (str_contains($rawMsg, 'PENOLAKAN FARMASI') || str_contains($rawMsg, 'kedaluwarsa')) {
                throw new PharmacyException('PENOLAKAN FARMASI: Batch obat kedaluwarsa dilarang keras diserahkan kepada pasien.');
            }

            throw new PharmacyException('Gagal mengeksekusi penyerahan resep FEFO: '.$rawMsg);
        }
    }

    /**
     * Menghasilkan pratinjau alokasi batch FEFO untuk telaah resep apoteker.
     *
     * @return array<int, array{
     *     detail_id: int,
     *     obat: Obat,
     *     jumlah_diminta: int,
     *     aturan_pakai: string,
     *     stok_layak: int,
     *     stok_cukup: bool,
     *     alokasi_batch: array<int, array{
     *         batch_id: int,
     *         nomor_batch: string,
     *         tanggal_kedaluwarsa: string,
     *         sisa_hari: int,
     *         lokasi_rak: string,
     *         ambil: int
     *     }>
     * }>
     */
    public function previewFefoAllocation(Resep $resep): array
    {
        $preview = [];

        foreach ($resep->detail as $detail) {
            $obat = $detail->obat;
            $sisaKebutuhan = $detail->jumlah_diminta;

            // Ambil batch layak (stok > 0 dan belum kedaluwarsa) diurutkan ED terdekat
            $validBatches = ObatBatch::query()
                ->where('obat_id', $obat->obat_id)
                ->where('stok_sisa', '>', 0)
                ->where('tanggal_kedaluwarsa', '>', today())
                ->orderBy('tanggal_kedaluwarsa', 'asc')
                ->orderBy('batch_id', 'asc')
                ->get();

            $totalStokLayak = $validBatches->sum('stok_sisa');
            $alokasi = [];

            foreach ($validBatches as $batch) {
                if ($sisaKebutuhan <= 0) {
                    break;
                }

                $ambil = min($batch->stok_sisa, $sisaKebutuhan);
                $alokasi[] = [
                    'batch_id' => $batch->batch_id,
                    'nomor_batch' => $batch->nomor_batch,
                    'tanggal_kedaluwarsa' => $batch->tanggal_kedaluwarsa->toDateString(),
                    'sisa_hari' => $batch->sisa_hari,
                    'lokasi_rak' => $batch->lokasi_rak,
                    'ambil' => $ambil,
                ];

                $sisaKebutuhan -= $ambil;
            }

            $preview[] = [
                'detail_id' => $detail->resep_detail_id,
                'obat' => $obat,
                'jumlah_diminta' => $detail->jumlah_diminta,
                'aturan_pakai' => $detail->aturan_pakai,
                'stok_layak' => $totalStokLayak,
                'stok_cukup' => $totalStokLayak >= $detail->jumlah_diminta,
                'alokasi_batch' => $alokasi,
            ];
        }

        return $preview;
    }

    /**
     * Mengambil daftar batch obat yang mendekati tanggal kedaluwarsa (<= 60 hari).
     *
     * @return Collection<int, ObatBatch>
     */
    public function getExpiringBatches(int $days = 60): Collection
    {
        return ObatBatch::query()
            ->with('obat')
            ->mendekatiKedaluwarsa($days)
            ->get();
    }

    /**
     * Mengambil daftar batch obat yang sudah kedaluwarsa (wajib karantina/diblokir).
     *
     * @return Collection<int, ObatBatch>
     */
    public function getExpiredBatches(): Collection
    {
        return ObatBatch::query()
            ->with('obat')
            ->where('stok_sisa', '>', 0)
            ->where('tanggal_kedaluwarsa', '<=', today())
            ->orderBy('tanggal_kedaluwarsa', 'asc')
            ->get();
    }
}
