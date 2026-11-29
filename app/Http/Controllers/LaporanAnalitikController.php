<?php

namespace App\Http\Controllers;

use App\Models\Poli;
use App\Services\AnalyticsReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanAnalitikController extends Controller
{
    public function __construct(
        protected AnalyticsReportService $analyticsService
    ) {}

    /**
     * Dashboard Ringkasan Eksekutif Analitik & Kepatuhan Privasi NIK.
     */
    public function index(): View
    {
        $year = (int) date('Y');
        $kunjunganGrowth = $this->analyticsService->getKunjunganPoliBulananGrowth($year);
        $topDiagnosa = $this->analyticsService->getTop10DiagnosaPerBab();
        $dokterRanking = $this->analyticsService->getDokterPoliRanking();
        $obatRisk = $this->analyticsService->getObatExpiringAssetRisk(60);

        return view('dashboard.manajemen', [
            'kunjunganGrowth' => array_slice($kunjunganGrowth, 0, 10),
            'topDiagnosa' => array_slice($topDiagnosa, 0, 10),
            'dokterRanking' => array_slice($dokterRanking, 0, 10),
            'obatRisk' => $obatRisk,
        ]);
    }

    /**
     * Laporan 1: 10 Diagnosa Terbanyak per Bab ICD-10.
     */
    public function diagnosaIcd(Request $request): View
    {
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $diagnosas = $this->analyticsService->getTop10DiagnosaPerBab($startDate, $endDate);

        // Kelompokkan per Bab ICD-10
        $groupedBab = [];
        foreach ($diagnosas as $d) {
            $key = $d->kode_bab.' - '.$d->nama_bab;
            if (! isset($groupedBab[$key])) {
                $groupedBab[$key] = [];
            }
            $groupedBab[$key][] = $d;
        }

        return view('laporan.diagnosa-icd', [
            'groupedBab' => $groupedBab,
            'totalData' => count($diagnosas),
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]);
    }

    /**
     * Laporan 2: Kunjungan per Poli per Bulan & MoM Growth %.
     */
    public function kunjunganPoli(Request $request): View
    {
        $year = $request->filled('year') ? (int) $request->query('year') : (int) date('Y');

        $kunjunganData = $this->analyticsService->getKunjunganPoliBulananGrowth($year);

        // Ambil daftar tahun unik untuk opsi filter
        $availableYears = range(date('Y'), date('Y') - 3);

        return view('laporan.kunjungan-poli', [
            'kunjunganData' => $kunjunganData,
            'selectedYear' => $year,
            'availableYears' => $availableYears,
        ]);
    }

    /**
     * Laporan 3: Peringkat Dokter berdasarkan Jumlah Pasien di Setiap Poli.
     */
    public function dokterRanking(Request $request): View
    {
        $poliId = $request->filled('poli_id') ? (int) $request->query('poli_id') : null;

        $rankings = $this->analyticsService->getDokterPoliRanking($poliId);
        $daftarPoli = Poli::query()->where('status_aktif', true)->orderBy('nama_poli')->get();

        return view('laporan.dokter-ranking', [
            'rankings' => $rankings,
            'daftarPoli' => $daftarPoli,
            'selectedPoliId' => $poliId,
        ]);
    }

    /**
     * Laporan 4: Daftar Obat yang Akan Kedaluwarsa dalam 60 Hari & Nilai Aset Risikonya.
     */
    public function obatExpiringRisk(Request $request): View
    {
        $days = (int) $request->query('days', 60);
        if ($days <= 0 || $days > 365) {
            $days = 60;
        }

        $obatRiskData = $this->analyticsService->getObatExpiringAssetRisk($days);

        return view('laporan.obat-expiring-risk', [
            'batches' => $obatRiskData['batches'],
            'totalBatchKritis' => $obatRiskData['total_batch_kritis'],
            'totalUnitKritis' => $obatRiskData['total_unit_kritis'],
            'totalNilaiRisiko' => $obatRiskData['total_nilai_risiko'],
            'selectedDays' => $days,
        ]);
    }

    /**
     * Ekspor Laporan Analitik ke File CSV.
     */
    public function export(Request $request, string $type): StreamedResponse
    {
        $data = match ($type) {
            'diagnosa_icd' => $this->analyticsService->getTop10DiagnosaPerBab(
                $request->query('start_date'),
                $request->query('end_date')
            ),
            'kunjungan_poli' => $this->analyticsService->getKunjunganPoliBulananGrowth(
                $request->filled('year') ? (int) $request->query('year') : null
            ),
            'dokter_ranking' => $this->analyticsService->getDokterPoliRanking(
                $request->filled('poli_id') ? (int) $request->query('poli_id') : null
            ),
            'obat_expiring' => $this->analyticsService->getObatExpiringAssetRisk(
                (int) $request->query('days', 60)
            ),
            default => abort(404, 'Tipe laporan tidak ditemukan.')
        };

        return $this->analyticsService->exportCsv($type, $data);
    }
}
