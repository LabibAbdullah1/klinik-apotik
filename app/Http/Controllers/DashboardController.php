<?php

namespace App\Http\Controllers;

use App\Models\AuditLogAktivitas;
use App\Models\Dokter;
use App\Models\JadwalPraktik;
use App\Models\Obat;
use App\Models\ObatBatch;
use App\Models\Pasien;
use App\Models\Pendaftaran;
use App\Models\Poli;
use App\Models\RekamMedis;
use App\Models\Resep;
use App\Models\User;
use App\Models\ViewPasienLaporan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function admin(): View
    {
        $totalUsers = User::count();
        $totalDokter = Dokter::count();
        $totalPoli = Poli::count();
        $totalPasien = Pasien::count();

        $antreanHariIni = Pendaftaran::whereDate('tanggal_kunjungan', today())->count();
        $antreanSelesaiHariIni = Pendaftaran::whereDate('tanggal_kunjungan', today())
            ->where('status_pendaftaran', 'Selesai')
            ->count();

        $recentLogs = AuditLogAktivitas::orderBy('waktu_log', 'desc')->limit(10)->get();

        $jadwalHariIni = JadwalPraktik::with(['poli', 'dokter'])
            ->where('status_jadwal', 'Aktif')
            ->get();

        return view('dashboard.admin', compact(
            'totalUsers',
            'totalDokter',
            'totalPoli',
            'totalPasien',
            'antreanHariIni',
            'antreanSelesaiHariIni',
            'recentLogs',
            'jadwalHariIni'
        ));
    }

    public function loket(): View
    {
        $today = today();

        $jadwalAktif = JadwalPraktik::with(['poli', 'dokter'])
            ->where('status_jadwal', 'Aktif')
            ->get()
            ->map(function ($jadwal) use ($today) {
                $terdaftar = Pendaftaran::where('jadwal_id', $jadwal->jadwal_id)
                    ->whereDate('tanggal_kunjungan', $today)
                    ->whereIn('status_pendaftaran', ['Menunggu', 'Diperiksa', 'Selesai'])
                    ->count();

                $jadwal->terdaftar_count = $terdaftar;
                $jadwal->sisa_kuota = max(0, $jadwal->kuota_harian - $terdaftar);

                return $jadwal;
            });

        $antreanHariIni = Pendaftaran::with(['pasien', 'jadwalPraktik.poli', 'jadwalPraktik.dokter'])
            ->whereDate('tanggal_kunjungan', $today)
            ->orderBy('nomor_antrean', 'asc')
            ->limit(20)
            ->get();

        $stats = [
            'total_daftar' => Pendaftaran::whereDate('tanggal_kunjungan', $today)->count(),
            'menunggu' => Pendaftaran::whereDate('tanggal_kunjungan', $today)->where('status_pendaftaran', 'Menunggu')->count(),
            'diperiksa' => Pendaftaran::whereDate('tanggal_kunjungan', $today)->where('status_pendaftaran', 'Diperiksa')->count(),
            'selesai' => Pendaftaran::whereDate('tanggal_kunjungan', $today)->where('status_pendaftaran', 'Selesai')->count(),
        ];

        return view('dashboard.loket', compact('jadwalAktif', 'antreanHariIni', 'stats'));
    }

    public function dokter(): View
    {
        $user = Auth::user();
        $dokter = Dokter::where('user_id', $user->user_id)->first();

        $today = today();

        if ($dokter) {
            $jadwalIds = JadwalPraktik::where('dokter_id', $dokter->dokter_id)->pluck('jadwal_id');

            $antreanMenunggu = Pendaftaran::with('pasien')
                ->whereIn('jadwal_id', $jadwalIds)
                ->whereDate('tanggal_kunjungan', $today)
                ->where('status_pendaftaran', 'Menunggu')
                ->orderBy('nomor_antrean', 'asc')
                ->get();

            $antreanDiperiksa = Pendaftaran::with('pasien')
                ->whereIn('jadwal_id', $jadwalIds)
                ->whereDate('tanggal_kunjungan', $today)
                ->where('status_pendaftaran', 'Diperiksa')
                ->first();

            $totalSelesaiHariIni = Pendaftaran::whereIn('jadwal_id', $jadwalIds)
                ->whereDate('tanggal_kunjungan', $today)
                ->where('status_pendaftaran', 'Selesai')
                ->count();

            $riwayatPemeriksaan = RekamMedis::with(['pendaftaran.pasien', 'diagnosaUtama.icd'])
                ->where('dokter_id', $dokter->dokter_id)
                ->orderBy('waktu_periksa', 'desc')
                ->limit(10)
                ->get();
        } else {
            $antreanMenunggu = collect();
            $antreanDiperiksa = null;
            $totalSelesaiHariIni = 0;
            $riwayatPemeriksaan = collect();
        }

        return view('dashboard.dokter', compact(
            'dokter',
            'antreanMenunggu',
            'antreanDiperiksa',
            'totalSelesaiHariIni',
            'riwayatPemeriksaan'
        ));
    }

    public function apoteker(): View
    {
        $resepMenunggu = Resep::with(['rekamMedis.pendaftaran.pasien', 'rekamMedis.dokter', 'detail.obat'])
            ->where('status_resep', 'Menunggu_Obat')
            ->orderBy('tanggal_resep', 'asc')
            ->get();

        $resepSelesaiHariIni = Resep::with(['rekamMedis.pendaftaran.pasien', 'apoteker'])
            ->where('status_resep', 'Diserahkan')
            ->whereDate('waktu_serah', today())
            ->orderBy('waktu_serah', 'desc')
            ->limit(10)
            ->get();

        $batchMendekatiEd = ObatBatch::with('obat')
            ->mendekatiKedaluwarsa(60)
            ->limit(10)
            ->get();

        $batchKedaluwarsa = ObatBatch::with('obat')
            ->where('tanggal_kedaluwarsa', '<=', today())
            ->where('stok_sisa', '>', 0)
            ->get();

        $stokMenipis = Obat::stokMenipis()->limit(10)->get();

        $stats = [
            'resep_menunggu' => $resepMenunggu->count(),
            'resep_selesai' => Resep::where('status_resep', 'Diserahkan')->whereDate('waktu_serah', today())->count(),
            'batch_kritis' => $batchMendekatiEd->count(),
            'batch_expired' => $batchKedaluwarsa->count(),
        ];

        return view('dashboard.apoteker', compact(
            'resepMenunggu',
            'resepSelesaiHariIni',
            'batchMendekatiEd',
            'batchKedaluwarsa',
            'stokMenipis',
            'stats'
        ));
    }

    public function manajemen(): View
    {
        // Strictly uses mysql_laporan / masked views
        $totalPasienTersamar = ViewPasienLaporan::count();

        $kunjunganPerPoli = DB::connection('mysql_laporan')
            ->table('vw_laporan_kunjungan_klinis')
            ->select('nama_poli', DB::raw('COUNT(*) as total_kunjungan'))
            ->groupBy('nama_poli')
            ->orderByDesc('total_kunjungan')
            ->get();

        $diagnosaTerbanyak = DB::connection('mysql_laporan')
            ->table('vw_laporan_kunjungan_klinis')
            ->select('kode_diagnosa_utama', 'diagnosa_utama', DB::raw('COUNT(*) as total_kasus'))
            ->whereNotNull('kode_diagnosa_utama')
            ->groupBy('kode_diagnosa_utama', 'diagnosa_utama')
            ->orderByDesc('total_kasus')
            ->limit(8)
            ->get();

        $recentKunjunganMasked = DB::connection('mysql_laporan')
            ->table('vw_laporan_kunjungan_klinis')
            ->orderBy('tanggal_kunjungan', 'desc')
            ->limit(10)
            ->get();

        return view('dashboard.manajemen', compact(
            'totalPasienTersamar',
            'kunjunganPerPoli',
            'diagnosaTerbanyak',
            'recentKunjunganMasked'
        ));
    }
}
