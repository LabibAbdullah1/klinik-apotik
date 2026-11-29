<?php

namespace Tests\Feature;

use App\Exceptions\QuotaExceededException;
use App\Models\Dokter;
use App\Models\JadwalPraktik;
use App\Models\Pasien;
use App\Models\Pendaftaran;
use App\Models\Poli;
use App\Models\User;
use App\Services\RegistrationService;
use Tests\TestCase;

class ConcurrencyRegistrationTest extends TestCase
{
    protected User $loketUser;

    protected Poli $testPoli;

    protected Dokter $testDokter;

    protected JadwalPraktik $testJadwal;

    protected Pasien $pasien1;

    protected Pasien $pasien2;

    protected function setUp(): void
    {
        parent::setUp();
        $this->loketUser = User::where('peran', 'loket')->first();
        $this->testPoli = Poli::first();
        $this->testDokter = Dokter::first();

        // Create a dedicated schedule with kuota = 2 for exact boundary testing
        $this->testJadwal = JadwalPraktik::create([
            'poli_id' => $this->testPoli->poli_id,
            'dokter_id' => $this->testDokter->dokter_id,
            'hari_praktik' => 'Kamis',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '12:00:00',
            'kuota_harian' => 2,
            'status_jadwal' => 'Aktif',
        ]);

        $this->pasien1 = Pasien::skip(0)->first();
        $this->pasien2 = Pasien::skip(1)->first();
    }

    protected function tearDown(): void
    {
        if (isset($this->testJadwal)) {
            Pendaftaran::where('jadwal_id', $this->testJadwal->jadwal_id)->delete();
            $this->testJadwal->delete();
        }
        parent::tearDown();
    }

    public function test_concurrent_quota_enforcement_rejects_overflow(): void
    {
        $service = app(RegistrationService::class);
        $testDate = '2026-12-03'; // Future specific test date

        // Register Patient 1 (Quota left: 2 -> 1)
        $reg1 = $service->registerPatient(
            pasienId: $this->pasien1->pasien_id,
            jadwalId: $this->testJadwal->jadwal_id,
            petugasId: $this->loketUser->user_id,
            tanggal: $testDate,
            keluhan: 'Keluhan pasien satu'
        );

        $this->assertEquals(1, $reg1->nomor_antrean);
        $this->assertEquals(1, $service->getSisaKuota($this->testJadwal->jadwal_id, $testDate));

        // Register Patient 2 (Quota left: 1 -> 0, sisa kuota terakhir)
        $reg2 = $service->registerPatient(
            pasienId: $this->pasien2->pasien_id,
            jadwalId: $this->testJadwal->jadwal_id,
            petugasId: $this->loketUser->user_id,
            tanggal: $testDate,
            keluhan: 'Keluhan pasien dua'
        );

        $this->assertEquals(2, $reg2->nomor_antrean);
        $this->assertEquals(0, $service->getSisaKuota($this->testJadwal->jadwal_id, $testDate));

        // Attempt Patient 3 on Full Quota -> Must throw QuotaExceededException
        $this->expectException(QuotaExceededException::class);
        $this->expectExceptionMessage('KUOTA PENUH');

        $service->registerPatient(
            pasienId: $this->pasien1->pasien_id,
            jadwalId: $this->testJadwal->jadwal_id,
            petugasId: $this->loketUser->user_id,
            tanggal: $testDate,
            keluhan: 'Keluhan pasien tiga yang melebihi kuota'
        );
    }

    public function test_pendaftaran_controller_store_redirects_to_tiket_on_success(): void
    {
        $testDate = '2026-12-10';

        $response = $this->actingAs($this->loketUser)->post(route('pendaftaran.store'), [
            'pasien_id' => $this->pasien1->pasien_id,
            'jadwal_id' => $this->testJadwal->jadwal_id,
            'tanggal_kunjungan' => $testDate,
            'keluhan_awal' => 'Demam dan sakit tenggorokan',
        ]);

        $created = Pendaftaran::where('jadwal_id', $this->testJadwal->jadwal_id)
            ->whereDate('tanggal_kunjungan', $testDate)
            ->first();

        $this->assertNotNull($created);
        $response->assertRedirect(route('pendaftaran.tiket', $created));
    }

    public function test_ticket_view_can_be_rendered_with_details(): void
    {
        $testDate = '2026-12-17';
        $service = app(RegistrationService::class);

        $pendaftaran = $service->registerPatient(
            pasienId: $this->pasien1->pasien_id,
            jadwalId: $this->testJadwal->jadwal_id,
            petugasId: $this->loketUser->user_id,
            tanggal: $testDate,
            keluhan: 'Keluhan uji cetak tiket'
        );

        $response = $this->actingAs($this->loketUser)->get(route('pendaftaran.tiket', $pendaftaran));

        $response->assertStatus(200);
        $response->assertSee('#'.$pendaftaran->nomor_antrean);
        $response->assertSee($this->pasien1->nama_pasien);
        $response->assertSee($this->testPoli->nama_poli);
    }

    public function test_cancelling_queue_releases_quota(): void
    {
        $testDate = '2026-12-24';
        $service = app(RegistrationService::class);

        $pendaftaran = $service->registerPatient(
            pasienId: $this->pasien1->pasien_id,
            jadwalId: $this->testJadwal->jadwal_id,
            petugasId: $this->loketUser->user_id,
            tanggal: $testDate,
            keluhan: 'Akan dibatalkan'
        );

        $this->assertEquals(1, $service->getSisaKuota($this->testJadwal->jadwal_id, $testDate));

        // Cancel the queue
        $response = $this->actingAs($this->loketUser)->post(route('pendaftaran.batal', $pendaftaran));
        $response->assertRedirect();

        $pendaftaran->refresh();
        $this->assertEquals('Batal', $pendaftaran->status_pendaftaran);

        // Quota should be released back to 2
        $this->assertEquals(2, $service->getSisaKuota($this->testJadwal->jadwal_id, $testDate));
    }

    public function test_tv_monitor_display_and_json_api_work(): void
    {
        // Public HTML view
        $viewResponse = $this->get(route('antrean.display'));
        $viewResponse->assertStatus(200);
        $viewResponse->assertSee('Display Monitor Antrean');

        // JSON API endpoint
        $apiResponse = $this->get(route('antrean.display.api'));
        $apiResponse->assertStatus(200);
        $apiResponse->assertJsonStructure([
            'status',
            'waktu',
            'tanggal',
            'data' => [
                '*' => [
                    'poli_id',
                    'kode_poli',
                    'nama_poli',
                    'lokasi_ruangan',
                    'sedang_diperiksa',
                    'antrean_berikutnya',
                    'total_hari_ini',
                    'total_selesai',
                ],
            ],
        ]);
    }
}
