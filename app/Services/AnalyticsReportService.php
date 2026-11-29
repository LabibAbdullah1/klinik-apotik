<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AnalyticsReportService
{
    protected string $connection = 'mysql_laporan';

    /**
     * Laporan 1: 10 Diagnosa Terbanyak per Bab ICD-10.
     * Menggunakan CTE dan Window Function DENSE_RANK() PARTITION BY kode_bab.
     *
     * @return array<int, object>
     */
    public function getTop10DiagnosaPerBab(?string $startDate = null, ?string $endDate = null): array
    {
        $sql = "
            WITH diagnosa_counts AS (
                SELECT 
                    bab.kode_icd AS kode_bab,
                    bab.nama_penyakit AS nama_bab,
                    kat.kode_icd AS kode_icd,
                    kat.nama_penyakit AS nama_penyakit,
                    COUNT(rmd.rm_diagnosa_id) AS total_kasus
                FROM rekam_medis_diagnosa rmd
                JOIN master_icd10 kat ON rmd.icd_id = kat.icd_id
                JOIN master_icd10 blok ON kat.parent_id = blok.icd_id
                JOIN master_icd10 bab ON blok.parent_id = bab.icd_id
                JOIN rekam_medis rm ON rmd.rekam_medis_id = rm.rekam_medis_id
                JOIN pendaftaran pd ON rm.pendaftaran_id = pd.pendaftaran_id
                WHERE rmd.jenis_diagnosa = 'Utama'
                AND (? IS NULL OR pd.tanggal_kunjungan >= ?)
                AND (? IS NULL OR pd.tanggal_kunjungan <= ?)
                GROUP BY bab.kode_icd, bab.nama_penyakit, kat.kode_icd, kat.nama_penyakit
            ),
            ranked_diagnosa AS (
                SELECT 
                    kode_bab,
                    nama_bab,
                    kode_icd,
                    nama_penyakit,
                    total_kasus,
                    DENSE_RANK() OVER (PARTITION BY kode_bab ORDER BY total_kasus DESC) AS peringkat
                FROM diagnosa_counts
            )
            SELECT * FROM ranked_diagnosa
            WHERE peringkat <= 10
            ORDER BY kode_bab ASC, peringkat ASC
        ";

        return DB::connection($this->connection)->select($sql, [
            $startDate, $startDate,
            $endDate, $endDate,
        ]);
    }

    /**
     * Laporan 2: Kunjungan per Poli per Bulan beserta Persentase Pertumbuhannya (MoM Growth).
     * Menggunakan CTE dan Window Function LAG() PARTITION BY poli_id.
     *
     * @return array<int, object>
     */
    public function getKunjunganPoliBulananGrowth(?int $year = null): array
    {
        $sql = "
            WITH kunjungan_bulanan AS (
                SELECT 
                    pl.poli_id,
                    pl.nama_poli,
                    DATE_FORMAT(pd.tanggal_kunjungan, '%Y-%m') AS periode_bulan,
                    COUNT(pd.pendaftaran_id) AS jumlah_kunjungan
                FROM pendaftaran pd
                JOIN jadwal_praktik jp ON pd.jadwal_id = jp.jadwal_id
                JOIN poli pl ON jp.poli_id = pl.poli_id
                WHERE pd.status_pendaftaran IN ('Selesai', 'Diperiksa')
                AND (? IS NULL OR YEAR(pd.tanggal_kunjungan) = ?)
                GROUP BY pl.poli_id, pl.nama_poli, DATE_FORMAT(pd.tanggal_kunjungan, '%Y-%m')
            ),
            growth_calc AS (
                SELECT 
                    poli_id,
                    nama_poli,
                    periode_bulan,
                    jumlah_kunjungan,
                    LAG(jumlah_kunjungan) OVER (PARTITION BY poli_id ORDER BY periode_bulan ASC) AS kunjungan_bulan_lalu
                FROM kunjungan_bulanan
            )
            SELECT 
                poli_id,
                nama_poli,
                periode_bulan,
                jumlah_kunjungan,
                kunjungan_bulan_lalu,
                CASE 
                    WHEN kunjungan_bulan_lalu IS NULL THEN 0.0
                    WHEN kunjungan_bulan_lalu = 0 THEN 100.0
                    ELSE ROUND(((jumlah_kunjungan - kunjungan_bulan_lalu) / kunjungan_bulan_lalu) * 100, 2)
                END AS persentase_pertumbuhan
            FROM growth_calc
            ORDER BY nama_poli ASC, periode_bulan DESC
        ";

        return DB::connection($this->connection)->select($sql, [$year, $year]);
    }

    /**
     * Laporan 3: Peringkat Dokter berdasarkan Jumlah Pasien di Setiap Poli.
     * Menggunakan CTE dan Window Function RANK() PARTITION BY poli_id serta DENSE_RANK() global.
     *
     * @return array<int, object>
     */
    public function getDokterPoliRanking(?int $poliId = null): array
    {
        $sql = '
            WITH dokter_kunjungan AS (
                SELECT 
                    pl.poli_id,
                    pl.nama_poli,
                    d.dokter_id,
                    d.nama_dokter,
                    d.spesialisasi,
                    COUNT(rm.rekam_medis_id) AS total_pasien_diperiksa
                FROM rekam_medis rm
                JOIN pendaftaran pd ON rm.pendaftaran_id = pd.pendaftaran_id
                JOIN jadwal_praktik jp ON pd.jadwal_id = jp.jadwal_id
                JOIN poli pl ON jp.poli_id = pl.poli_id
                JOIN dokter d ON rm.dokter_id = d.dokter_id
                WHERE (? IS NULL OR pl.poli_id = ?)
                GROUP BY pl.poli_id, pl.nama_poli, d.dokter_id, d.nama_dokter, d.spesialisasi
            )
            SELECT 
                poli_id,
                nama_poli,
                dokter_id,
                nama_dokter,
                spesialisasi,
                total_pasien_diperiksa,
                RANK() OVER (PARTITION BY poli_id ORDER BY total_pasien_diperiksa DESC) AS peringkat_poli,
                DENSE_RANK() OVER (ORDER BY total_pasien_diperiksa DESC) AS peringkat_klinik_global
            FROM dokter_kunjungan
            ORDER BY nama_poli ASC, peringkat_poli ASC
        ';

        return DB::connection($this->connection)->select($sql, [$poliId, $poliId]);
    }

    /**
     * Laporan 4: Daftar Obat yang Akan Kedaluwarsa dalam 60 Hari beserta Nilai Aset Risikonya.
     * Menggunakan CTE menghitung sisa hari, kuantitas stok sisa, harga beli, dan total nilai aset finansial risiko rupiah.
     *
     * @return array{
     *     batches: array<int, object>,
     *     total_batch_kritis: int,
     *     total_unit_kritis: int,
     *     total_nilai_risiko: float
     * }
     */
    public function getObatExpiringAssetRisk(int $days = 60): array
    {
        $sql = '
            WITH batch_expiring AS (
                SELECT 
                    ob.batch_id,
                    ob.nomor_batch,
                    ob.obat_id,
                    o.kode_obat,
                    o.nama_obat,
                    o.golongan_obat,
                    o.satuan,
                    ob.lokasi_rak,
                    ob.tanggal_kedaluwarsa,
                    DATEDIFF(ob.tanggal_kedaluwarsa, CURDATE()) AS sisa_hari,
                    ob.stok_sisa,
                    ob.harga_beli,
                    (ob.stok_sisa * ob.harga_beli) AS nilai_aset_risiko
                FROM obat_batch ob
                JOIN obat o ON ob.obat_id = o.obat_id
                WHERE ob.stok_sisa > 0
                AND ob.tanggal_kedaluwarsa BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY)
            )
            SELECT 
                be.*,
                CASE 
                    WHEN be.sisa_hari <= 15 THEN \'Kritis Tinggi (Segera Retur)\'
                    WHEN be.sisa_hari <= 30 THEN \'Kritis Sedang (Prioritas FEFO)\'
                    ELSE \'Waspada (Mendekati ED)\'
                END AS tingkat_urgensi
            FROM batch_expiring be
            ORDER BY be.tanggal_kedaluwarsa ASC, be.nilai_aset_risiko DESC
        ';

        $batches = DB::connection($this->connection)->select($sql, [$days]);

        $totalUnitKritis = 0;
        $totalNilaiRisiko = 0.0;

        foreach ($batches as $b) {
            $totalUnitKritis += (int) $b->stok_sisa;
            $totalNilaiRisiko += (float) $b->nilai_aset_risiko;
        }

        return [
            'batches' => $batches,
            'total_batch_kritis' => count($batches),
            'total_unit_kritis' => $totalUnitKritis,
            'total_nilai_risiko' => $totalNilaiRisiko,
        ];
    }

    /**
     * Menghasilkan file CSV unduhan untuk laporan analitik.
     */
    public function exportCsv(string $reportType, array $data): StreamedResponse
    {
        $fileName = "laporan_{$reportType}_".date('Ymd_His').'.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($reportType, $data): void {
            $output = fopen('php://output', 'w');
            fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM untuk Excel

            switch ($reportType) {
                case 'diagnosa_icd':
                    fputcsv($output, ['Peringkat', 'Kode Bab', 'Nama Bab ICD-10', 'Kode Diagnosa', 'Nama Penyakit', 'Total Kasus']);
                    foreach ($data as $row) {
                        fputcsv($output, [
                            $row->peringkat,
                            $row->kode_bab,
                            $row->nama_bab,
                            $row->kode_icd,
                            $row->nama_penyakit,
                            $row->total_kasus,
                        ]);
                    }
                    break;

                case 'kunjungan_poli':
                    fputcsv($output, ['Poli Pelayanan', 'Periode Bulan', 'Kunjungan Bulan Ini', 'Kunjungan Bulan Lalu', 'Pertumbuhan (%)']);
                    foreach ($data as $row) {
                        fputcsv($output, [
                            $row->nama_poli,
                            $row->periode_bulan,
                            $row->jumlah_kunjungan,
                            $row->kunjungan_bulan_lalu ?? 0,
                            $row->persentase_pertumbuhan.'%',
                        ]);
                    }
                    break;

                case 'dokter_ranking':
                    fputcsv($output, ['Peringkat Poli', 'Peringkat Klinik', 'Nama Poli', 'Nama Dokter', 'Spesialisasi', 'Total Pasien Diperiksa']);
                    foreach ($data as $row) {
                        fputcsv($output, [
                            $row->peringkat_poli,
                            $row->peringkat_klinik_global,
                            $row->nama_poli,
                            $row->nama_dokter,
                            $row->spesialisasi,
                            $row->total_pasien_diperiksa,
                        ]);
                    }
                    break;

                case 'obat_expiring':
                    fputcsv($output, ['Tingkat Urgensi', 'Nomor Batch', 'Kode Obat', 'Nama Obat', 'Golongan', 'Tanggal ED', 'Sisa Hari', 'Stok Sisa', 'Harga Beli (Rp)', 'Nilai Aset Risiko (Rp)', 'Lokasi Rak']);
                    $batches = $data['batches'] ?? $data;
                    foreach ($batches as $row) {
                        fputcsv($output, [
                            $row->tingkat_urgensi,
                            $row->nomor_batch,
                            $row->kode_obat,
                            $row->nama_obat,
                            $row->golongan_obat,
                            $row->tanggal_kedaluwarsa,
                            $row->sisa_hari,
                            $row->stok_sisa,
                            $row->harga_beli,
                            $row->nilai_aset_risiko,
                            $row->lokasi_rak,
                        ]);
                    }
                    break;
            }

            fclose($output);
        }, 200, $headers);
    }
}
