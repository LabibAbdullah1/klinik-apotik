<?php

namespace App\Services;

use App\Models\AuditLogAktivitas;
use App\Models\Pendaftaran;
use App\Models\RekamMedis;
use App\Models\RekamMedisAddendum;
use App\Models\RekamMedisDiagnosa;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

class MedicalRecordService
{
    /**
     * Menyimpan pemeriksaan rekam medis baru (SOAP, tanda vital, dan diagnosa ICD-10).
     *
     * @param  array{
     *     pendaftaran_id: int,
     *     tekanan_darah: string,
     *     suhu_tubuh: float|string,
     *     nadi: int|string,
     *     berat_badan: float|string,
     *     tinggi_badan: float|string,
     *     anamnesis: string,
     *     pemeriksaan_fisik: string,
     *     tindakan_medis?: string|null,
     *     catatan_edukasi?: string|null,
     *     diagnosa_utama_id: int,
     *     diagnosa_utama_keterangan?: string|null,
     *     diagnosa_sekunder?: array<int, array{icd_id: int, keterangan?: string|null}>
     * }  $data
     *
     * @throws InvalidArgumentException|RuntimeException
     */
    public function storeMedicalRecord(array $data, int $dokterId, Pendaftaran $pendaftaran): RekamMedis
    {
        return DB::transaction(function () use ($data, $dokterId, $pendaftaran): RekamMedis {
            // Validasi apakah pendaftaran sudah memiliki rekam medis
            $existing = RekamMedis::query()
                ->where('pendaftaran_id', $pendaftaran->pendaftaran_id)
                ->first();

            if ($existing !== null) {
                throw new InvalidArgumentException("Pendaftaran #{$pendaftaran->pendaftaran_id} sudah memiliki rekam medis terkait.");
            }

            // Validasi diagnosa utama wajib ada
            if (empty($data['diagnosa_utama_id'])) {
                throw new InvalidArgumentException('Diagnosa utama wajib dipilih tepat satu kode ICD-10.');
            }

            // Buat record rekam medis permanen (Append-only)
            $rekamMedis = RekamMedis::create([
                'pendaftaran_id' => $pendaftaran->pendaftaran_id,
                'dokter_id' => $dokterId,
                'waktu_periksa' => now(),
                'tekanan_darah' => $data['tekanan_darah'],
                'suhu_tubuh' => $data['suhu_tubuh'],
                'nadi' => (int) $data['nadi'],
                'berat_badan' => $data['berat_badan'],
                'tinggi_badan' => $data['tinggi_badan'],
                'anamnesis' => $data['anamnesis'],
                'pemeriksaan_fisik' => $data['pemeriksaan_fisik'],
                'tindakan_medis' => $data['tindakan_medis'] ?? null,
                'catatan_edukasi' => $data['catatan_edukasi'] ?? null,
            ]);

            // Simpan Diagnosa Utama (tepat 1)
            RekamMedisDiagnosa::create([
                'rekam_medis_id' => $rekamMedis->rekam_medis_id,
                'icd_id' => (int) $data['diagnosa_utama_id'],
                'jenis_diagnosa' => 'Utama',
                'keterangan' => $data['diagnosa_utama_keterangan'] ?? null,
            ]);

            // Simpan Diagnosa Sekunder (jika ada)
            if (! empty($data['diagnosa_sekunder']) && is_array($data['diagnosa_sekunder'])) {
                $seenSecondaryIds = [(int) $data['diagnosa_utama_id']];

                foreach ($data['diagnosa_sekunder'] as $sekunder) {
                    $icdId = (int) ($sekunder['icd_id'] ?? 0);
                    if ($icdId > 0 && ! in_array($icdId, $seenSecondaryIds, true)) {
                        RekamMedisDiagnosa::create([
                            'rekam_medis_id' => $rekamMedis->rekam_medis_id,
                            'icd_id' => $icdId,
                            'jenis_diagnosa' => 'Sekunder',
                            'keterangan' => $sekunder['keterangan'] ?? null,
                        ]);
                        $seenSecondaryIds[] = $icdId;
                    }
                }
            }

            // Perbarui status pendaftaran menjadi 'Selesai'
            $pendaftaran->update([
                'status_pendaftaran' => 'Selesai',
            ]);

            // Catat log audit aktivitas
            AuditLogAktivitas::create([
                'waktu_log' => now(),
                'nama_tabel' => 'rekam_medis',
                'aksi' => 'INSERT',
                'record_id' => $rekamMedis->rekam_medis_id,
                'user_db' => Auth::user()?->email ?? 'system',
                'keterangan' => "Pemeriksaan medis pendaftaran #{$pendaftaran->pendaftaran_id} selesai oleh dokter ID #{$dokterId}.",
            ]);

            return $rekamMedis->load(['diagnosa.icd', 'dokter', 'pendaftaran.pasien']);
        });
    }

    /**
     * Membuat catatan addendum pada rekam medis yang telah terkunci.
     *
     * @throws InvalidArgumentException
     */
    public function createAddendum(
        RekamMedis $rekamMedis,
        int $dokterId,
        string $alasanKoreksi,
        string $catatanKoreksi
    ): RekamMedisAddendum {
        $alasan = trim($alasanKoreksi);
        $catatan = trim($catatanKoreksi);

        if ($alasan === '') {
            throw new InvalidArgumentException('Alasan koreksi addendum wajib diisi.');
        }

        if ($catatan === '') {
            throw new InvalidArgumentException('Catatan koreksi addendum wajib diisi.');
        }

        return DB::transaction(function () use ($rekamMedis, $dokterId, $alasan, $catatan): RekamMedisAddendum {
            $addendum = RekamMedisAddendum::create([
                'rekam_medis_id' => $rekamMedis->rekam_medis_id,
                'dokter_id' => $dokterId,
                'waktu_addendum' => now(),
                'alasan_koreksi' => $alasan,
                'catatan_koreksi' => $catatan,
            ]);

            AuditLogAktivitas::create([
                'waktu_log' => now(),
                'nama_tabel' => 'rekam_medis_addendum',
                'aksi' => 'INSERT',
                'record_id' => $addendum->addendum_id,
                'user_db' => Auth::user()?->email ?? 'system',
                'keterangan' => "Addendum ditambahkan pada rekam medis #{$rekamMedis->rekam_medis_id} oleh dokter ID #{$dokterId}.",
            ]);

            return $addendum->load('dokter');
        });
    }
}
