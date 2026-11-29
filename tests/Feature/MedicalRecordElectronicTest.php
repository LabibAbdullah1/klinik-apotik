<?php

namespace Tests\Feature;

use App\Models\Dokter;
use App\Models\JadwalPraktik;
use App\Models\MasterIcd10;
use App\Models\Pasien;
use App\Models\Pendaftaran;
use App\Models\Poli;
use App\Models\RekamMedis;
use App\Models\User;
use RuntimeException;
use Tests\TestCase;

class MedicalRecordElectronicTest extends TestCase
{
    protected User $dokterUser;

    protected Dokter $dokter;

    protected JadwalPraktik $testJadwal;

    protected Pasien $testPasien;

    protected function setUp(): void
    {
        parent::setUp();

        $this->dokterUser = User::where('peran', 'dokter')->first();
        $this->dokter = $this->dokterUser->dokter;
        $this->testPasien = Pasien::first();

        $poli = Poli::first();
        $this->testJadwal = JadwalPraktik::create([
            'poli_id' => $poli->poli_id,
            'dokter_id' => $this->dokter->dokter_id,
            'hari_praktik' => 'Senin',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '12:00:00',
            'kuota_harian' => 50,
            'status_jadwal' => 'Aktif',
        ]);
    }

    /**
     * Memastikan dokter dapat melihat antrean pemeriksaan poli.
     */
    public function test_dokter_can_view_poli_antrean_list(): void
    {
        $response = $this->actingAs($this->dokterUser)->get(route('poli.antrean'));

        $response->assertStatus(200);
        $response->assertViewIs('dokter.antrean');
        $response->assertSee('Daftar Antrean Pasien Hari Ini');
    }

    /**
     * Memastikan alur pemeriksaan: panggil pasien -> status berubah menjadi 'Diperiksa'.
     */
    public function test_dokter_can_start_patient_examination(): void
    {
        $uniqueAntrean = rand(100, 9999);
        $pendaftaran = Pendaftaran::create([
            'pasien_id' => $this->testPasien->pasien_id,
            'jadwal_id' => $this->testJadwal->jadwal_id,
            'tanggal_kunjungan' => now()->toDateString(),
            'nomor_antrean' => $uniqueAntrean,
            'keluhan_awal' => 'Uji klinis panggil antrean',
            'status_pendaftaran' => 'Menunggu',
        ]);

        $response = $this->actingAs($this->dokterUser)->post(route('poli.mulai', $pendaftaran));

        $response->assertRedirect(route('poli.periksa', $pendaftaran));
        $this->assertEquals('Diperiksa', $pendaftaran->fresh()->status_pendaftaran);
    }

    /**
     * Memastikan dokter dapat menyimpan SOAP, tanda vital, dan 1 diagnosa utama + sekunder.
     */
    public function test_dokter_can_store_complete_medical_record_soap_and_icd10(): void
    {
        $uniqueAntrean = rand(100, 9999);
        $pendaftaran = Pendaftaran::create([
            'pasien_id' => $this->testPasien->pasien_id,
            'jadwal_id' => $this->testJadwal->jadwal_id,
            'tanggal_kunjungan' => now()->toDateString(),
            'nomor_antrean' => $uniqueAntrean,
            'keluhan_awal' => 'Keluhan pusing dan batuk berdahak',
            'status_pendaftaran' => 'Diperiksa',
        ]);

        $icdUtama = MasterIcd10::where('tingkat', 'Kategori')->first();
        $icdSekunder = MasterIcd10::where('tingkat', 'Kategori')->where('icd_id', '!=', $icdUtama->icd_id)->first();

        $payload = [
            'pendaftaran_id' => $pendaftaran->pendaftaran_id,
            'tekanan_darah' => '130/85',
            'suhu_tubuh' => '36.8',
            'nadi' => 84,
            'berat_badan' => '65.5',
            'tinggi_badan' => '170.0',
            'anamnesis' => 'Pasien mengeluh pusing berputar sejak 2 hari lalu disertai batuk berdahak encer.',
            'pemeriksaan_fisik' => 'KU: Baik, CM. TD: 130/85 mmHg. Thorax: Vesikuler +/+, rhonki halus minimal.',
            'tindakan_medis' => 'Edukasi istirahat dan hidrasi cairan hangat.',
            'catatan_edukasi' => 'Kurangi konsumsi natrium tinggi, kontrol ulang bila keluhan menetap dalam 3 hari.',
            'diagnosa_utama_id' => $icdUtama->icd_id,
            'diagnosa_utama_keterangan' => 'Derajat I ringan',
            'diagnosa_sekunder' => [
                [
                    'icd_id' => $icdSekunder->icd_id,
                    'keterangan' => 'Akut hari ke-2',
                ],
            ],
        ];

        $response = $this->actingAs($this->dokterUser)->post(route('poli.store'), $payload);

        $response->assertSessionHasNoErrors();
        $rekamMedis = RekamMedis::where('pendaftaran_id', $pendaftaran->pendaftaran_id)->first();
        $this->assertNotNull($rekamMedis);

        $response->assertRedirect(route('rekam-medis.show', $rekamMedis));

        // Verifikasi pendaftaran berubah menjadi Selesai
        $this->assertEquals('Selesai', $pendaftaran->fresh()->status_pendaftaran);

        // Verifikasi diagnosa utama (tepat 1)
        $this->assertNotNull($rekamMedis->diagnosaUtama);
        $this->assertEquals($icdUtama->icd_id, $rekamMedis->diagnosaUtama->icd_id);

        // Verifikasi diagnosa sekunder
        $this->assertCount(1, $rekamMedis->diagnosaSekunder);
        $this->assertEquals($icdSekunder->icd_id, $rekamMedis->diagnosaSekunder->first()->icd_id);

        // Verifikasi Audit Log
        $this->assertDatabaseHas('audit_log_aktivitas', [
            'nama_tabel' => 'rekam_medis',
            'record_id' => $rekamMedis->rekam_medis_id,
            'aksi' => 'INSERT',
        ]);
    }

    /**
     * Memastikan immutability: upaya UPDATE atau DELETE langsung pada Rekam Medis ditolak (PMK 24/2022).
     */
    public function test_rekam_medis_immutability_rejects_direct_update_and_delete(): void
    {
        $rekamMedis = RekamMedis::first();
        $this->assertNotNull($rekamMedis, 'Rekam medis harus ada di database.');

        // 1. Coba UPDATE via model Eloquent -> Wajib lempar RuntimeException
        $updateBlocked = false;
        try {
            $rekamMedis->update(['anamnesis' => 'Mencoba merubah isi catatan klinis secara ilegal']);
        } catch (RuntimeException $e) {
            $updateBlocked = true;
            $this->assertStringContainsString('PMK 24/2022', $e->getMessage());
        }
        $this->assertTrue($updateBlocked, 'Eloquent updating hook harus mencegah mutasi rekam medis.');

        // 2. Coba DELETE via model Eloquent -> Wajib lempar RuntimeException
        $deleteBlocked = false;
        try {
            $rekamMedis->delete();
        } catch (RuntimeException $e) {
            $deleteBlocked = true;
            $this->assertStringContainsString('PMK 24/2022', $e->getMessage());
        }
        $this->assertTrue($deleteBlocked, 'Eloquent deleting hook harus mencegah penghapusan rekam medis.');
    }

    /**
     * Memastikan pembuatan addendum koreksi rekam medis bekerja sesuai regulasi.
     */
    public function test_dokter_can_add_addendum_to_locked_medical_record(): void
    {
        $rekamMedis = RekamMedis::first();
        $this->assertNotNull($rekamMedis);

        $addendumPayload = [
            'alasan_koreksi' => 'Klarifikasi hasil laboratorium susulan darah lengkap',
            'catatan_koreksi' => 'Hasil laboratorium Hb: 14.2 g/dL, Leukosit: 7.800 /uL, Trombosit: 250.000 /uL. Kesan dalam batas normal.',
        ];

        $response = $this->actingAs($this->dokterUser)->post(
            route('rekam-medis.addendum', $rekamMedis),
            $addendumPayload
        );

        $response->assertRedirect(route('rekam-medis.show', $rekamMedis));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('rekam_medis_addendum', [
            'rekam_medis_id' => $rekamMedis->rekam_medis_id,
            'dokter_id' => $this->dokter->dokter_id,
            'alasan_koreksi' => $addendumPayload['alasan_koreksi'],
        ]);

        $this->assertDatabaseHas('audit_log_aktivitas', [
            'nama_tabel' => 'rekam_medis_addendum',
            'aksi' => 'INSERT',
        ]);
    }

    /**
     * Memastikan API hierarki ICD-10 dan pencarian cepat merespon dengan benar.
     */
    public function test_icd10_hierarchy_and_search_apis(): void
    {
        // 1. API Hierarchy Bab
        $responseBab = $this->actingAs($this->dokterUser)->getJson(route('api.icd.hierarchy', ['type' => 'bab']));
        $responseBab->assertStatus(200);
        $responseBab->assertJsonStructure(['status', 'type', 'data']);
        $this->assertNotEmpty($responseBab->json('data'));

        // 2. API Hierarchy Blok
        $babId = $responseBab->json('data.0.icd_id');
        $responseBlok = $this->actingAs($this->dokterUser)->getJson(route('api.icd.hierarchy', [
            'type' => 'blok',
            'parent_id' => $babId,
        ]));
        $responseBlok->assertStatus(200);

        // 3. API Autocomplete Search
        $responseSearch = $this->actingAs($this->dokterUser)->getJson(route('api.icd.search', ['q' => 'Hipertensi']));
        $responseSearch->assertStatus(200);
        $responseSearch->assertJsonStructure(['status', 'query', 'data']);
    }
}
