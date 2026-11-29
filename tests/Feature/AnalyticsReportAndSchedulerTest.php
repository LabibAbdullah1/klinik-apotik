<?php

namespace Tests\Feature;

use App\Models\AuditLogAktivitas;
use App\Models\JadwalPraktik;
use App\Models\Pasien;
use App\Models\Pendaftaran;
use App\Models\User;
use App\Services\AnalyticsReportService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class AnalyticsReportAndSchedulerTest extends TestCase
{
    protected User $manajemenUser;

    protected User $adminUser;

    protected User $loketUser;

    protected User $dokterUser;

    protected AnalyticsReportService $reportService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->manajemenUser = User::where('peran', 'manajemen')->firstOrFail();
        $this->adminUser = User::where('peran', 'admin')->firstOrFail();
        $this->loketUser = User::where('peran', 'loket')->firstOrFail();
        $this->dokterUser = User::where('peran', 'dokter')->firstOrFail();

        $this->reportService = app(AnalyticsReportService::class);
    }

    /**
     * Memverifikasi dashboard analitik eksekutif hanya dapat diakses oleh Manajemen & Admin,
     * serta melarang peran Loket dan Dokter (RBAC Enforcement).
     */
    public function test_executive_analytics_dashboard_access_control(): void
    {
        // 1. Manajemen dapat mengakses dashboard analitik eksekutif
        $response = $this->actingAs($this->manajemenUser)->get(route('laporan.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Ringkasan Eksekutif');
        $response->assertSee('NIK Masked Verified');

        // 2. Admin juga dapat mengakses
        $adminResponse = $this->actingAs($this->adminUser)->get(route('laporan.dashboard'));
        $adminResponse->assertStatus(200);

        // 3. Loket dilarang mengakses modul analitik eksekutif (403 Forbidden)
        $loketResponse = $this->actingAs($this->loketUser)->get(route('laporan.dashboard'));
        $loketResponse->assertStatus(403);

        // 4. Dokter dilarang mengakses modul analitik eksekutif (403 Forbidden)
        $dokterResponse = $this->actingAs($this->dokterUser)->get(route('laporan.dashboard'));
        $dokterResponse->assertStatus(403);
    }

    /**
     * Memverifikasi Laporan 1: 10 Diagnosa Terbanyak per Bab ICD-10 dengan Window Function DENSE_RANK().
     */
    public function test_report_1_top_10_diagnosa_per_bab_icd10(): void
    {
        // Uji query service langsung
        $results = $this->reportService->getTop10DiagnosaPerBab();
        $this->assertIsArray($results);

        if (! empty($results)) {
            $first = $results[0];
            $this->assertObjectHasProperty('kode_bab', $first);
            $this->assertObjectHasProperty('nama_bab', $first);
            $this->assertObjectHasProperty('kode_icd', $first);
            $this->assertObjectHasProperty('nama_penyakit', $first);
            $this->assertObjectHasProperty('total_kasus', $first);
            $this->assertObjectHasProperty('peringkat', $first);
            $this->assertLessThanOrEqual(10, $first->peringkat);
        }

        // Uji HTTP Controller endpoint
        $response = $this->actingAs($this->manajemenUser)->get(route('laporan.diagnosa-icd'));
        $response->assertStatus(200);
        $response->assertSee('10 Diagnosa Terbanyak per Bab ICD-10');
        $response->assertSee('DENSE_RANK');
    }

    /**
     * Memverifikasi Laporan 2: Kunjungan per Poli per Bulan beserta Persentase Pertumbuhannya (LAG Window Function).
     */
    public function test_report_2_kunjungan_poli_bulanan_and_lag_growth(): void
    {
        // Uji query service langsung
        $results = $this->reportService->getKunjunganPoliBulananGrowth();
        $this->assertIsArray($results);

        if (! empty($results)) {
            $first = $results[0];
            $this->assertObjectHasProperty('poli_id', $first);
            $this->assertObjectHasProperty('nama_poli', $first);
            $this->assertObjectHasProperty('periode_bulan', $first);
            $this->assertObjectHasProperty('jumlah_kunjungan', $first);
            $this->assertObjectHasProperty('kunjungan_bulan_lalu', $first);
            $this->assertObjectHasProperty('persentase_pertumbuhan', $first);
        }

        // Uji HTTP Controller endpoint
        $response = $this->actingAs($this->manajemenUser)->get(route('laporan.kunjungan-poli'));
        $response->assertStatus(200);
        $response->assertSee('Tren Kunjungan per Poli per Bulan');
        $response->assertSee('LAG');
    }

    /**
     * Memverifikasi Laporan 3: Peringkat Dokter berdasarkan Jumlah Pasien di Setiap Poli (RANK & DENSE_RANK).
     */
    public function test_report_3_dokter_poli_ranking(): void
    {
        // Uji query service langsung
        $results = $this->reportService->getDokterPoliRanking();
        $this->assertIsArray($results);

        if (! empty($results)) {
            $first = $results[0];
            $this->assertObjectHasProperty('poli_id', $first);
            $this->assertObjectHasProperty('nama_poli', $first);
            $this->assertObjectHasProperty('dokter_id', $first);
            $this->assertObjectHasProperty('nama_dokter', $first);
            $this->assertObjectHasProperty('total_pasien_diperiksa', $first);
            $this->assertObjectHasProperty('peringkat_poli', $first);
            $this->assertObjectHasProperty('peringkat_klinik_global', $first);
        }

        // Uji HTTP Controller endpoint
        $response = $this->actingAs($this->manajemenUser)->get(route('laporan.dokter-ranking'));
        $response->assertStatus(200);
        $response->assertSee('Peringkat Dokter berdasarkan Beban Pelayanan Pasien');
        $response->assertSee('RANK');
    }

    /**
     * Memverifikasi Laporan 4: Obat Mendekati Kedaluwarsa <= 60 Hari & Perhitungan Nilai Aset Finansial Risiko.
     */
    public function test_report_4_obat_expiring_asset_risk_calculation(): void
    {
        // Uji query service langsung
        $reportData = $this->reportService->getObatExpiringAssetRisk(60);

        $this->assertArrayHasKey('batches', $reportData);
        $this->assertArrayHasKey('total_batch_kritis', $reportData);
        $this->assertArrayHasKey('total_unit_kritis', $reportData);
        $this->assertArrayHasKey('total_nilai_risiko', $reportData);

        if (! empty($reportData['batches'])) {
            $firstBatch = $reportData['batches'][0];
            $this->assertObjectHasProperty('nomor_batch', $firstBatch);
            $this->assertObjectHasProperty('nama_obat', $firstBatch);
            $this->assertObjectHasProperty('sisa_hari', $firstBatch);
            $this->assertObjectHasProperty('stok_sisa', $firstBatch);
            $this->assertObjectHasProperty('harga_beli', $firstBatch);
            $this->assertObjectHasProperty('nilai_aset_risiko', $firstBatch);
            $this->assertLessThanOrEqual(60, $firstBatch->sisa_hari);
        }

        // Uji HTTP Controller endpoint
        $response = $this->actingAs($this->manajemenUser)->get(route('laporan.obat-expiring-risk'));
        $response->assertStatus(200);
        $response->assertSee('Daftar Obat Mendekati Kedaluwarsa');
        $response->assertSee('Total Nilai Aset Berisiko');
    }

    /**
     * Memverifikasi ekspor CSV untuk keempat laporan analitik menghasilkan streaming valid.
     */
    public function test_csv_export_streams_valid_content_for_all_reports(): void
    {
        $types = ['diagnosa_icd', 'kunjungan_poli', 'dokter_ranking', 'obat_expiring'];

        foreach ($types as $type) {
            $response = $this->actingAs($this->manajemenUser)->get(route('laporan.export', ['type' => $type]));

            $response->assertStatus(200);
            $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
            $disposition = $response->headers->get('Content-Disposition');
            $this->assertStringContainsString('attachment; filename=', (string) $disposition);
            $this->assertStringContainsString($type, (string) $disposition);
        }
    }

    /**
     * Memverifikasi Artisan Command klinik:batal-antrean-harian secara otomatis
     * membatalkan antrean Menunggu pada hari yang ditentukan menjadi Batal_Otomatis
     * dan mencatat riwayat ke audit_log_aktivitas.
     */
    public function test_artisan_command_auto_batal_antrean_cancels_overdue_waiting_queues(): void
    {
        $pasien = Pasien::first() ?? Pasien::factory()->create();
        $jadwal = JadwalPraktik::first();

        $pastDate = Carbon::yesterday()->toDateString();

        // Buat data antrean berstatus Menunggu untuk tanggal kemarin
        $pendaftaran = Pendaftaran::create([
            'pasien_id' => $pasien->pasien_id,
            'jadwal_id' => $jadwal->jadwal_id,
            'petugas_user_id' => $this->loketUser->user_id,
            'tanggal_kunjungan' => $pastDate,
            'nomor_antrean' => rand(700, 899),
            'keluhan_awal' => 'Keluhan antrean pengujian pembatalan otomatis',
            'status_pendaftaran' => 'Menunggu',
            'waktu_daftar' => now()->subDay(),
        ]);

        $this->assertEquals('Menunggu', $pendaftaran->status_pendaftaran);

        // Eksekusi artisan command dengan parameter target tanggal kemarin
        $exitCode = Artisan::call('klinik:batal-antrean-harian', [
            '--tanggal' => $pastDate,
        ]);

        $this->assertEquals(0, $exitCode);

        // Verifikasi status pendaftaran berubah menjadi Batal_Otomatis
        $pendaftaran->refresh();
        $this->assertEquals('Batal_Otomatis', $pendaftaran->status_pendaftaran);

        // Verifikasi audit_log_aktivitas mencatat entri pembatalan scheduler
        $auditLog = AuditLogAktivitas::where('nama_tabel', 'pendaftaran')
            ->where('record_id', 'BATCH_SCHEDULER')
            ->where('aksi', 'UPDATE')
            ->latest('waktu_log')
            ->first();

        $this->assertNotNull($auditLog);
        $this->assertStringContainsString('Artisan scheduler akhir hari membatalkan', $auditLog->keterangan);
    }
}
