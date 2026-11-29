<?php

namespace Tests\Feature;

use App\Exceptions\QuotaExceededException;
use App\Models\Apoteker;
use App\Models\Dokter;
use App\Models\JadwalPraktik;
use App\Models\Obat;
use App\Models\ObatBatch;
use App\Models\Pasien;
use App\Models\Pendaftaran;
use App\Models\PenyerahanObatBatch;
use App\Models\Poli;
use App\Models\RekamMedis;
use App\Models\RekamMedisAddendum;
use App\Models\Resep;
use App\Models\ResepDetail;
use App\Models\User;
use App\Services\PharmacyService;
use App\Services\RegistrationService;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

class MandatoryInvariantsStressTest extends TestCase
{
    protected User $loketUser;

    protected User $dokterUser;

    protected Dokter $dokter;

    protected User $apotekerUser;

    protected Apoteker $apoteker;

    protected Poli $poli;

    protected function setUp(): void
    {
        parent::setUp();

        $this->loketUser = User::where('peran', 'loket')->firstOrFail();
        $this->dokterUser = User::where('peran', 'dokter')->firstOrFail();
        $this->dokter = $this->dokterUser->dokter;
        $this->apotekerUser = User::where('peran', 'apoteker')->firstOrFail();
        $this->apoteker = $this->apotekerUser->apoteker;
        $this->poli = Poli::firstOrFail();
    }

    /**
     * =========================================================================
     * SKENARIO UJI 1: ANTI-RACE CONDITION & ROW-LEVEL LOCKING SISA KUOTA TERAKHIR
     * =========================================================================
     * Mensimulasikan persaingan kuota terakhir (= 1) di mana transaksi pertama berhasil
     * mengamankan nomor antrean terakhir (COMMIT), dan transaksi konkuren kedua ditolak
     * bersih dengan QuotaExceededException (ROLLBACK).
     */
    public function test_mandatory_scenario_1_concurrency_last_quota_allocation_and_rejection(): void
    {
        $regService = app(RegistrationService::class);
        $testDate = Carbon::now()->addDays(rand(20, 60))->toDateString();

        // 1. Buat jadwal pengujian terisolasi dengan kuota_harian tepat 1
        $jadwal = JadwalPraktik::create([
            'poli_id' => $this->poli->poli_id,
            'dokter_id' => $this->dokter->dokter_id,
            'hari_praktik' => 'Senin',
            'jam_mulai' => '13:00:00',
            'jam_selesai' => '16:00:00',
            'kuota_harian' => 1,
            'status_jadwal' => 'Aktif',
        ]);

        $pasienA = Pasien::skip(0)->firstOrFail();
        $pasienB = Pasien::skip(1)->firstOrFail();

        $this->assertEquals(1, $regService->getSisaKuota($jadwal->jadwal_id, $testDate));

        // 2. Petugas 1 merebut sisa kuota terakhir (= 1)
        $pendaftaranSukses = $regService->registerPatient(
            pasienId: $pasienA->pasien_id,
            jadwalId: $jadwal->jadwal_id,
            petugasId: $this->loketUser->user_id,
            tanggal: $testDate,
            keluhan: 'Pendaftar pertama kuota sisa 1'
        );

        $this->assertInstanceOf(Pendaftaran::class, $pendaftaranSukses);
        $this->assertEquals(1, $pendaftaranSukses->nomor_antrean);
        $this->assertEquals(0, $regService->getSisaKuota($jadwal->jadwal_id, $testDate));

        // 3. Petugas 2 mencoba mendaftarkan Pasien B pada jadwal yang sama persis
        // Harus melempar QuotaExceededException dan tidak boleh ada baris pendaftaran ganda
        $caughtException = null;

        try {
            $regService->registerPatient(
                pasienId: $pasienB->pasien_id,
                jadwalId: $jadwal->jadwal_id,
                petugasId: $this->loketUser->user_id,
                tanggal: $testDate,
                keluhan: 'Pendaftar kedua berebut kuota terakhir yang sudah 0'
            );
        } catch (QuotaExceededException $e) {
            $caughtException = $e;
        }

        $this->assertNotNull($caughtException, 'Pendaftaran konkuren kedua wajib melempar QuotaExceededException.');
        $this->assertStringContainsString('KUOTA PENUH', $caughtException->getMessage());

        // 4. Pastikan di database hanya ada tepat 1 pendaftaran dan sisa kuota tetap 0
        $totalPendaftaran = Pendaftaran::where('jadwal_id', $jadwal->jadwal_id)
            ->whereDate('tanggal_kunjungan', $testDate)
            ->count();
        $this->assertEquals(1, $totalPendaftaran);
        $this->assertEquals(0, $regService->getSisaKuota($jadwal->jadwal_id, $testDate));

        // Bersihkan data uji
        Pendaftaran::where('jadwal_id', $jadwal->jadwal_id)->delete();
        $jadwal->delete();
    }

    /**
     * =========================================================================
     * SKENARIO UJI 2: DISPENSASI APOTEK BERBASIS FEFO MULTI-BATCH MELEWATI BATCH ED
     * =========================================================================
     * Memverifikasi algoritma FEFO apotek:
     * - Batch kedaluwarsa (ED <= CURDATE()) sama sekali dilewati (0 kuantitas terambil).
     * - Batch paling cepat kedaluwarsa diambil pertama sampai habis.
     * - Sisa kebutuhan dipecah otomatis ke batch berikutnya dalam satu transaksi ACID.
     */
    public function test_mandatory_scenario_2_fefo_dispensation_skips_expired_and_splits_batches(): void
    {
        $pharmacyService = app(PharmacyService::class);
        $uniqueId = rand(1000, 9999);

        // 1. Buat Master Obat Uji
        $obat = Obat::create([
            'kode_obat' => 'OBT-STRESS-'.$uniqueId,
            'nama_obat' => 'Cefixime Trihydrate 200mg '.$uniqueId,
            'zat_aktif' => 'Cefixime 200mg',
            'golongan_obat' => 'Keras',
            'bentuk_sediaan' => 'Kapsul',
            'satuan' => 'Kapsul',
            'stok_total' => 0,
            'stok_minimum' => 5,
            'harga_jual' => 12000,
            'status_aktif' => 'Aktif',
        ]);

        // 2. Buat 3 Batch Obat:
        // Batch A: KEDALUWARSA (kemarin), stok 20
        $batchExpired = ObatBatch::create([
            'obat_id' => $obat->obat_id,
            'nomor_batch' => 'BTH-EXP-'.$uniqueId,
            'tanggal_produksi' => Carbon::now()->subMonths(12)->toDateString(),
            'tanggal_kedaluwarsa' => Carbon::now()->subDays(1)->toDateString(),
            'stok_awal' => 20,
            'stok_sisa' => 20,
            'harga_beli' => 8000,
            'lokasi_rak' => 'RAK-KARANTINA',
        ]);

        // Batch B: FEFO PRIORITAS 1 (kedaluwarsa 15 hari lagi), stok 4
        $batchPriority1 = ObatBatch::create([
            'obat_id' => $obat->obat_id,
            'nomor_batch' => 'BTH-NEAR-'.$uniqueId,
            'tanggal_produksi' => Carbon::now()->subMonths(6)->toDateString(),
            'tanggal_kedaluwarsa' => Carbon::now()->addDays(15)->toDateString(),
            'stok_awal' => 4,
            'stok_sisa' => 4,
            'harga_beli' => 8000,
            'lokasi_rak' => 'RAK-FEFO-01',
        ]);

        // Batch C: FEFO PRIORITAS 2 (kedaluwarsa 60 hari lagi), stok 10
        $batchPriority2 = ObatBatch::create([
            'obat_id' => $obat->obat_id,
            'nomor_batch' => 'BTH-SAFE-'.$uniqueId,
            'tanggal_produksi' => Carbon::now()->subMonths(2)->toDateString(),
            'tanggal_kedaluwarsa' => Carbon::now()->addDays(60)->toDateString(),
            'stok_awal' => 10,
            'stok_sisa' => 10,
            'harga_beli' => 8000,
            'lokasi_rak' => 'RAK-SAFE-02',
        ]);

        // Pastikan trigger database menyinkronkan stok total obat (20 + 4 + 10 = 34)
        $obat->refresh();
        $this->assertEquals(34, $obat->stok_total);

        // 3. Buat Rekam Medis & Resep dengan permintaan = 7 Kapsul
        $pasien = Pasien::firstOrFail();
        $jadwal = JadwalPraktik::firstOrFail();

        $pendaftaran = Pendaftaran::create([
            'pasien_id' => $pasien->pasien_id,
            'jadwal_id' => $jadwal->jadwal_id,
            'petugas_user_id' => $this->loketUser->user_id,
            'tanggal_kunjungan' => Carbon::today()->toDateString(),
            'nomor_antrean' => rand(600, 899),
            'keluhan_awal' => 'Keluhan uji FEFO multi-batch stress test',
            'status_pendaftaran' => 'Diperiksa',
            'waktu_daftar' => now(),
        ]);

        $rekamMedis = RekamMedis::create([
            'pendaftaran_id' => $pendaftaran->pendaftaran_id,
            'dokter_id' => $this->dokter->dokter_id,
            'waktu_periksa' => now(),
            'tekanan_darah' => '120/80',
            'suhu_tubuh' => 38.0,
            'nadi' => 80,
            'berat_badan' => 60.0,
            'tinggi_badan' => 170.0,
            'anamnesis' => 'Demam dan radang tenggorokan akut',
            'pemeriksaan_fisik' => 'Faring hiperemis',
        ]);

        $resep = Resep::create([
            'no_resep' => 'RSP-TEST-'.$uniqueId,
            'rekam_medis_id' => $rekamMedis->rekam_medis_id,
            'apoteker_id' => null,
            'tanggal_resep' => now(),
            'status_resep' => 'Menunggu_Obat',
            'catatan_alergi' => 'Tidak ada alergi',
        ]);

        $detailResep = ResepDetail::create([
            'resep_id' => $resep->resep_id,
            'obat_id' => $obat->obat_id,
            'jumlah_diminta' => 7, // Butuh 7 kapsul
            'aturan_pakai' => '2 x 1 kapsul sehari sesudah makan',
        ]);

        // 4. Eksekusi penyerahan obat FEFO via PharmacyService
        $dispensedResep = $pharmacyService->dispenseFefo($resep, $this->apoteker->apoteker_id);

        $this->assertEquals('Diserahkan', $dispensedResep->status_resep);
        $this->assertEquals($this->apoteker->apoteker_id, $dispensedResep->apoteker_id);

        // 5. Verifikasi Alokasi Batch Presisi:
        // - Batch Expired: WAJIB 0 kuantitas terambil (stok tetap 20)
        $batchExpired->refresh();
        $this->assertEquals(20, $batchExpired->stok_sisa, 'Batch kedaluwarsa dilarang dipotong!');

        // - Batch Priority 1: Terambil 4 kapsul (stok sisa = 0)
        $batchPriority1->refresh();
        $this->assertEquals(0, $batchPriority1->stok_sisa, 'Batch prioritas 1 wajib habis dipotong lebih dulu.');

        // - Batch Priority 2: Terambil sisa 3 kapsul (stok sisa = 10 - 3 = 7)
        $batchPriority2->refresh();
        $this->assertEquals(7, $batchPriority2->stok_sisa, 'Batch prioritas 2 wajib menampung sisa kuantitas.');

        // - Total stok obat tersinkronisasi: 34 - 7 = 27
        $obat->refresh();
        $this->assertEquals(27, $obat->stok_total);

        // - Verifikasi rincian tabel penyerahan_obat_batch
        $batchAllocations = PenyerahanObatBatch::where('resep_detail_id', $detailResep->resep_detail_id)->get();
        $this->assertCount(2, $batchAllocations, 'Wajib terbagi tepat ke 2 batch layak FEFO.');

        $allocP1 = $batchAllocations->where('batch_id', $batchPriority1->batch_id)->first();
        $allocP2 = $batchAllocations->where('batch_id', $batchPriority2->batch_id)->first();
        $allocExp = $batchAllocations->where('batch_id', $batchExpired->batch_id)->first();

        $this->assertNull($allocExp, 'Batch kedaluwarsa tidak boleh ada pada penyerahan_obat_batch.');
        $this->assertNotNull($allocP1);
        $this->assertEquals(4, $allocP1->jumlah_diambil);
        $this->assertNotNull($allocP2);
        $this->assertEquals(3, $allocP2->jumlah_diambil);
    }

    /**
     * =========================================================================
     * SKENARIO UJI 3: IMMUTABILITY REKAM MEDIS (PMK NO. 24/2022) & ADDENDUM
     * =========================================================================
     * Memverifikasi penolakan mutasi dan penghapusan rekam medis di 2 layer:
     * 1. Layer Laravel Eloquent Model Hook (RuntimeException)
     * 2. Layer Database Engine Trigger (trg_rm_before_update & trg_rm_before_delete)
     * Serta memverifikasi bahwa perbaikan medis hanya sah melalui RekamMedisAddendum.
     */
    public function test_mandatory_scenario_3_rekam_medis_immutability_and_addendum(): void
    {
        $pasien = Pasien::firstOrFail();
        $jadwal = JadwalPraktik::firstOrFail();

        $pendaftaran = Pendaftaran::create([
            'pasien_id' => $pasien->pasien_id,
            'jadwal_id' => $jadwal->jadwal_id,
            'petugas_user_id' => $this->loketUser->user_id,
            'tanggal_kunjungan' => Carbon::today()->toDateString(),
            'nomor_antrean' => rand(900, 999),
            'keluhan_awal' => 'Keluhan uji immutability rekam medis',
            'status_pendaftaran' => 'Selesai',
            'waktu_daftar' => now(),
        ]);

        $rekamMedis = RekamMedis::create([
            'pendaftaran_id' => $pendaftaran->pendaftaran_id,
            'dokter_id' => $this->dokter->dokter_id,
            'waktu_periksa' => now(),
            'tekanan_darah' => '120/80',
            'suhu_tubuh' => 36.5,
            'nadi' => 80,
            'berat_badan' => 65.0,
            'tinggi_badan' => 170.0,
            'anamnesis' => 'Anamnesis asli terproteksi regulasi PMK 24/2022',
            'pemeriksaan_fisik' => 'Fisik normal',
        ]);

        // A. Penolakan Update via Eloquent Model Hook
        $eloquentUpdateException = null;
        try {
            $rekamMedis->update(['anamnesis' => 'Upaya manipulasi rekam medis']);
        } catch (RuntimeException $e) {
            $eloquentUpdateException = $e;
        }

        $this->assertNotNull($eloquentUpdateException);
        $this->assertStringContainsString('PMK 24/2022', $eloquentUpdateException->getMessage());

        // B. Penolakan Delete via Eloquent Model Hook
        $eloquentDeleteException = null;
        try {
            $rekamMedis->delete();
        } catch (RuntimeException $e) {
            $eloquentDeleteException = $e;
        }

        $this->assertNotNull($eloquentDeleteException);
        $this->assertStringContainsString('PMK 24/2022', $eloquentDeleteException->getMessage());

        // C. Penolakan Update via Raw SQL (Database Trigger trg_rm_before_update)
        $rawUpdateException = null;
        try {
            DB::statement('UPDATE rekam_medis SET anamnesis = ? WHERE rekam_medis_id = ?', [
                'Bypass attempt to change anamnesis',
                $rekamMedis->rekam_medis_id,
            ]);
        } catch (QueryException $e) {
            $rawUpdateException = $e;
        }

        $this->assertNotNull($rawUpdateException, 'Database trigger trg_rm_before_update wajib menolak UPDATE.');
        $this->assertStringContainsString('PMK 24/2022', $rawUpdateException->getMessage());

        // D. Penolakan Delete via Raw SQL (Database Trigger trg_rm_before_delete)
        $rawDeleteException = null;
        try {
            DB::statement('DELETE FROM rekam_medis WHERE rekam_medis_id = ?', [
                $rekamMedis->rekam_medis_id,
            ]);
        } catch (QueryException $e) {
            $rawDeleteException = $e;
        }

        $this->assertNotNull($rawDeleteException, 'Database trigger trg_rm_before_delete wajib menolak DELETE.');
        $this->assertStringContainsString('PMK 24/2022', $rawDeleteException->getMessage());

        // E. Koreksi yang Sah: Menambahkan Addendum Resmi
        $addendum = RekamMedisAddendum::create([
            'rekam_medis_id' => $rekamMedis->rekam_medis_id,
            'dokter_id' => $this->dokter->dokter_id,
            'waktu_addendum' => now(),
            'alasan_koreksi' => 'Koreksi penulisan hasil laboratorium tambahan',
            'catatan_koreksi' => 'Hasil Hb: 14.2 g/dL, Leukosit: 7.500 /uL dalam batas normal.',
        ]);

        $this->assertInstanceOf(RekamMedisAddendum::class, $addendum);
        $this->assertEquals($rekamMedis->rekam_medis_id, $addendum->rekam_medis_id);

        // Rekam medis asal tetap tidak berubah
        $rekamMedis->refresh();
        $this->assertEquals('Anamnesis asli terproteksi regulasi PMK 24/2022', $rekamMedis->anamnesis);
        $this->assertCount(1, $rekamMedis->addendum);
    }
}
