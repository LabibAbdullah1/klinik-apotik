<?php

namespace Tests\Feature;

use App\Exceptions\PharmacyException;
use App\Models\Apoteker;
use App\Models\Dokter;
use App\Models\JadwalPraktik;
use App\Models\Obat;
use App\Models\ObatBatch;
use App\Models\Pasien;
use App\Models\Pendaftaran;
use App\Models\Poli;
use App\Models\RekamMedis;
use App\Models\RekamMedisDiagnosa;
use App\Models\Resep;
use App\Models\User;
use App\Services\PharmacyService;
use Tests\TestCase;

class PharmacyFefoDispensationTest extends TestCase
{
    protected User $apotekerUser;

    protected Apoteker $apoteker;

    protected User $dokterUser;

    protected Dokter $dokter;

    protected PharmacyService $pharmacyService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->apotekerUser = User::where('peran', 'apoteker')->first();
        $this->apoteker = $this->apotekerUser->apoteker;

        $this->dokterUser = User::where('peran', 'dokter')->first();
        $this->dokter = $this->dokterUser->dokter;

        $this->pharmacyService = app(PharmacyService::class);
    }

    /**
     * Helper untuk membuat Rekam Medis pengujian lengkap.
     */
    protected function createTestRekamMedis(): RekamMedis
    {
        $pasien = Pasien::first();
        $poli = Poli::first();
        $jadwal = JadwalPraktik::first();

        $pendaftaran = Pendaftaran::create([
            'pasien_id' => $pasien->pasien_id,
            'jadwal_id' => $jadwal->jadwal_id,
            'tanggal_kunjungan' => now()->toDateString(),
            'nomor_antrean' => rand(1000, 9999),
            'keluhan_awal' => 'Keluhan uji farmasi',
            'status_pendaftaran' => 'Selesai',
        ]);

        $rm = RekamMedis::create([
            'pendaftaran_id' => $pendaftaran->pendaftaran_id,
            'dokter_id' => $this->dokter->dokter_id,
            'waktu_periksa' => now(),
            'tekanan_darah' => '120/80',
            'suhu_tubuh' => 36.5,
            'nadi' => 80,
            'berat_badan' => 60,
            'tinggi_badan' => 165,
            'anamnesis' => 'Keluhan uji farmasi FEFO',
            'pemeriksaan_fisik' => 'KU baik, compos mentis',
        ]);

        RekamMedisDiagnosa::create([
            'rekam_medis_id' => $rm->rekam_medis_id,
            'icd_id' => 3, // Hipertensi
            'jenis_diagnosa' => 'Utama',
        ]);

        return $rm;
    }

    /**
     * Memastikan penerimaan batch obat menyinkronkan stok_total obat via database trigger.
     */
    public function test_batch_creation_syncs_obat_stok_total_via_database_trigger(): void
    {
        $uniqueCode = 'OBT-TST-'.rand(1000, 9999);
        $obat = Obat::create([
            'kode_obat' => $uniqueCode,
            'nama_obat' => 'Obat Uji Trigger',
            'zat_aktif' => 'Test Compound',
            'golongan_obat' => 'Bebas',
            'bentuk_sediaan' => 'Tablet',
            'satuan' => 'Strip',
            'stok_total' => 0,
            'stok_minimum' => 10,
            'harga_jual' => 15000,
        ]);

        $this->assertEquals(0, $obat->fresh()->stok_total);

        // Tambah Batch 1 (50 unit)
        $this->pharmacyService->createBatch([
            'obat_id' => $obat->obat_id,
            'nomor_batch' => 'BTH-T1-'.rand(100, 999),
            'tanggal_produksi' => now()->subMonths(2)->toDateString(),
            'tanggal_kedaluwarsa' => now()->addMonths(12)->toDateString(),
            'stok_awal' => 50,
            'harga_beli' => 10000,
            'lokasi_rak' => 'RAK-T1',
        ]);

        // Verifikasi trigger trg_obat_batch_after_insert mengupdate obat.stok_total
        $this->assertEquals(50, $obat->fresh()->stok_total);

        // Tambah Batch 2 (30 unit)
        $this->pharmacyService->createBatch([
            'obat_id' => $obat->obat_id,
            'nomor_batch' => 'BTH-T2-'.rand(100, 999),
            'tanggal_produksi' => now()->subMonth()->toDateString(),
            'tanggal_kedaluwarsa' => now()->addMonths(18)->toDateString(),
            'stok_awal' => 30,
            'harga_beli' => 10000,
            'lokasi_rak' => 'RAK-T2',
        ]);

        $this->assertEquals(80, $obat->fresh()->stok_total);
    }

    /**
     * Memastikan penyerahan obat FEFO memprioritaskan batch yang paling cepat kedaluwarsa.
     */
    public function test_fefo_dispensation_selects_earliest_expiring_batch(): void
    {
        $uniqueCode = 'OBT-FEFO-'.rand(1000, 9999);
        $obat = Obat::create([
            'kode_obat' => $uniqueCode,
            'nama_obat' => 'Amoxicillin Uji FEFO',
            'zat_aktif' => 'Amoxicillin 500mg',
            'golongan_obat' => 'Keras',
            'bentuk_sediaan' => 'Kapsul',
            'satuan' => 'Strip',
            'stok_total' => 0,
            'stok_minimum' => 5,
            'harga_jual' => 12000,
        ]);

        // Batch A: Expired 120 hari lagi (stok: 20)
        $batchJauh = $this->pharmacyService->createBatch([
            'obat_id' => $obat->obat_id,
            'nomor_batch' => 'BTH-FAR-'.rand(100, 999),
            'tanggal_produksi' => now()->subMonths(3)->toDateString(),
            'tanggal_kedaluwarsa' => now()->addDays(120)->toDateString(),
            'stok_awal' => 20,
            'harga_beli' => 8000,
            'lokasi_rak' => 'RAK-A',
        ]);

        // Batch B: Expired 30 hari lagi (stok: 20) -> Harus diprioritaskan FEFO
        $batchDekat = $this->pharmacyService->createBatch([
            'obat_id' => $obat->obat_id,
            'nomor_batch' => 'BTH-NEAR-'.rand(100, 999),
            'tanggal_produksi' => now()->subMonths(6)->toDateString(),
            'tanggal_kedaluwarsa' => now()->addDays(30)->toDateString(),
            'stok_awal' => 20,
            'harga_beli' => 8000,
            'lokasi_rak' => 'RAK-B',
        ]);

        $rm = $this->createTestRekamMedis();

        // Dokter buat resep 10 strip
        $resep = $this->pharmacyService->createResep($rm->rekam_medis_id, [
            [
                'obat_id' => $obat->obat_id,
                'jumlah_diminta' => 10,
                'aturan_pakai' => '3x1 sehari sesudah makan',
            ],
        ]);

        // Apoteker serahkan obat FEFO
        $this->pharmacyService->dispenseFefo($resep, $this->apoteker->apoteker_id);

        // Verifikasi Batch Dekat terpotong 10 unit (sisa 10)
        $this->assertEquals(10, $batchDekat->fresh()->stok_sisa);
        // Batch Jauh tidak tersentuh (tetap 20)
        $this->assertEquals(20, $batchJauh->fresh()->stok_sisa);
        // Total obat tersisa 30
        $this->assertEquals(30, $obat->fresh()->stok_total);

        // Status resep menjadi Diserahkan
        $this->assertEquals('Diserahkan', $resep->fresh()->status_resep);
    }

    /**
     * Memastikan penyerahan obat FEFO memecah ke beberapa batch (multi-batch split) saat batch pertama habis.
     */
    public function test_fefo_multi_batch_split_allocation_across_batches(): void
    {
        $uniqueCode = 'OBT-SPLIT-'.rand(1000, 9999);
        $obat = Obat::create([
            'kode_obat' => $uniqueCode,
            'nama_obat' => 'Paracetamol Multi-Batch',
            'zat_aktif' => 'Paracetamol 500mg',
            'golongan_obat' => 'Bebas',
            'bentuk_sediaan' => 'Tablet',
            'satuan' => 'Strip',
            'stok_total' => 0,
            'stok_minimum' => 5,
            'harga_jual' => 8000,
        ]);

        // Batch 1: ED 20 hari lagi, stok HANYA 5 unit
        $batch1 = $this->pharmacyService->createBatch([
            'obat_id' => $obat->obat_id,
            'nomor_batch' => 'BTH-SP1-'.rand(100, 999),
            'tanggal_produksi' => now()->subMonths(6)->toDateString(),
            'tanggal_kedaluwarsa' => now()->addDays(20)->toDateString(),
            'stok_awal' => 5,
            'harga_beli' => 5000,
            'lokasi_rak' => 'RAK-1',
        ]);

        // Batch 2: ED 80 hari lagi, stok 20 unit
        $batch2 = $this->pharmacyService->createBatch([
            'obat_id' => $obat->obat_id,
            'nomor_batch' => 'BTH-SP2-'.rand(100, 999),
            'tanggal_produksi' => now()->subMonths(2)->toDateString(),
            'tanggal_kedaluwarsa' => now()->addDays(80)->toDateString(),
            'stok_awal' => 20,
            'harga_beli' => 5000,
            'lokasi_rak' => 'RAK-2',
        ]);

        $rm = $this->createTestRekamMedis();

        // Dokter resepkan 12 unit (butuh 5 dari Batch 1 + 7 dari Batch 2)
        $resep = $this->pharmacyService->createResep($rm->rekam_medis_id, [
            [
                'obat_id' => $obat->obat_id,
                'jumlah_diminta' => 12,
                'aturan_pakai' => '3x1 tablet',
            ],
        ]);

        $this->pharmacyService->dispenseFefo($resep, $this->apoteker->apoteker_id);

        // Batch 1 habis (stok_sisa = 0)
        $this->assertEquals(0, $batch1->fresh()->stok_sisa);
        // Batch 2 terpotong 7 (stok_sisa = 13)
        $this->assertEquals(13, $batch2->fresh()->stok_sisa);
        // Total obat tersisa 13
        $this->assertEquals(13, $obat->fresh()->stok_total);

        // Verifikasi alokasi detail batch memiliki 2 baris alokasi
        $resepDetail = $resep->fresh()->detail->first();
        $this->assertCount(2, $resepDetail->penyerahanBatch);
    }

    /**
     * Memastikan penyerahan obat diblokir keras jika batch berstatus kedaluwarsa (<= CURDATE()).
     */
    public function test_dispensation_strictly_blocks_expired_batches(): void
    {
        $uniqueCode = 'OBT-EXP-'.rand(1000, 9999);
        $obat = Obat::create([
            'kode_obat' => $uniqueCode,
            'nama_obat' => 'Obat Kedaluwarsa',
            'zat_aktif' => 'Expired Substance',
            'golongan_obat' => 'Keras',
            'bentuk_sediaan' => 'Tablet',
            'satuan' => 'Strip',
            'stok_total' => 0,
            'stok_minimum' => 5,
            'harga_jual' => 10000,
        ]);

        // Masukkan batch yang sudah kedaluwarsa (kemarin)
        // Bypass validasi request dengan langsung insert model
        $expiredBatch = ObatBatch::create([
            'obat_id' => $obat->obat_id,
            'nomor_batch' => 'BTH-EXPIRED-'.rand(100, 999),
            'tanggal_produksi' => now()->subYears(2)->toDateString(),
            'tanggal_kedaluwarsa' => now()->subDay()->toDateString(), // KEDALUWARSA
            'stok_awal' => 50,
            'stok_sisa' => 50,
            'harga_beli' => 6000,
            'lokasi_rak' => 'RAK-KARANTINA',
        ]);

        $rm = $this->createTestRekamMedis();

        $resep = $this->pharmacyService->createResep($rm->rekam_medis_id, [
            [
                'obat_id' => $obat->obat_id,
                'jumlah_diminta' => 5,
                'aturan_pakai' => '1x1 malam',
            ],
        ]);

        // Coba serahkan -> Wajib ditolak PharmacyException (stok layak tidak mencukupi / kedaluwarsa diblokir)
        $this->expectException(PharmacyException::class);
        $this->pharmacyService->dispenseFefo($resep, $this->apoteker->apoteker_id);
    }

    /**
     * Memastikan penyerahan obat gagal jika stok obat tidak mencukupi.
     */
    public function test_dispensation_fails_when_stock_insufficient(): void
    {
        $uniqueCode = 'OBT-DEF-'.rand(1000, 9999);
        $obat = Obat::create([
            'kode_obat' => $uniqueCode,
            'nama_obat' => 'Obat Stok Kurang',
            'zat_aktif' => 'Test Compound',
            'golongan_obat' => 'Bebas',
            'bentuk_sediaan' => 'Sirup',
            'satuan' => 'Botol',
            'stok_total' => 0,
            'stok_minimum' => 5,
            'harga_jual' => 25000,
        ]);

        // Masukkan batch hanya 3 botol
        $this->pharmacyService->createBatch([
            'obat_id' => $obat->obat_id,
            'nomor_batch' => 'BTH-DEF-'.rand(100, 999),
            'tanggal_produksi' => now()->subMonth()->toDateString(),
            'tanggal_kedaluwarsa' => now()->addMonths(6)->toDateString(),
            'stok_awal' => 3,
            'harga_beli' => 18000,
            'lokasi_rak' => 'RAK-S',
        ]);

        $rm = $this->createTestRekamMedis();

        // Resepkan 10 botol (lebih besar dari stok 3)
        $resep = $this->pharmacyService->createResep($rm->rekam_medis_id, [
            [
                'obat_id' => $obat->obat_id,
                'jumlah_diminta' => 10,
                'aturan_pakai' => '3x1 sendok teh',
            ],
        ]);

        $this->expectException(PharmacyException::class);
        $this->expectExceptionMessage('STOK TIDAK MENCUKUPI');

        $this->pharmacyService->dispenseFefo($resep, $this->apoteker->apoteker_id);
    }

    /**
     * Memastikan etiket thermal dan struk penyerahan merender rincian batch dengan benar.
     */
    public function test_thermal_etiket_view_renders_dispensed_batches_and_details(): void
    {
        $uniqueCode = 'OBT-ETK-'.rand(1000, 9999);
        $obat = Obat::create([
            'kode_obat' => $uniqueCode,
            'nama_obat' => 'Cefixime 200mg',
            'zat_aktif' => 'Cefixime Trihydrate',
            'golongan_obat' => 'Keras',
            'bentuk_sediaan' => 'Kapsul',
            'satuan' => 'Strip',
            'stok_total' => 0,
            'stok_minimum' => 5,
            'harga_jual' => 35000,
        ]);

        $batch = $this->pharmacyService->createBatch([
            'obat_id' => $obat->obat_id,
            'nomor_batch' => 'BTH-ETK-01',
            'tanggal_produksi' => now()->subMonths(2)->toDateString(),
            'tanggal_kedaluwarsa' => now()->addMonths(10)->toDateString(),
            'stok_awal' => 20,
            'harga_beli' => 25000,
            'lokasi_rak' => 'RAK-K1',
        ]);

        $rm = $this->createTestRekamMedis();

        $resep = $this->pharmacyService->createResep($rm->rekam_medis_id, [
            [
                'obat_id' => $obat->obat_id,
                'jumlah_diminta' => 5,
                'aturan_pakai' => '2x1 kapsul sesudah makan',
                'catatan_racikan' => 'Habiskan antibiotik',
            ],
        ]);

        $this->pharmacyService->dispenseFefo($resep, $this->apoteker->apoteker_id);

        $response = $this->actingAs($this->apotekerUser)->get(route('apotek.resep.etiket', $resep));

        $response->assertStatus(200);
        $response->assertViewIs('apotek.resep.etiket');
        $response->assertSee('BTH-ETK-01');
        $response->assertSee('Cefixime 200mg');
        $response->assertSee('2x1 kapsul sesudah makan');
    }

    /**
     * Memastikan apoteker dapat mengakses seluruh antarmuka operasional apotek.
     */
    public function test_apoteker_can_access_obat_crud_and_batch_monitoring(): void
    {
        // 1. Master Obat Index
        $responseObat = $this->actingAs($this->apotekerUser)->get(route('apotek.obat.index'));
        $responseObat->assertStatus(200);

        // 2. Batch Monitoring Index
        $responseBatch = $this->actingAs($this->apotekerUser)->get(route('apotek.batch.index'));
        $responseBatch->assertStatus(200);

        // 3. Antrean Resep Index
        $responseResep = $this->actingAs($this->apotekerUser)->get(route('apotek.resep.index'));
        $responseResep->assertStatus(200);
    }
}
