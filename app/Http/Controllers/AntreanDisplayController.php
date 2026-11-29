<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\Poli;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class AntreanDisplayController extends Controller
{
    public function index(): View
    {
        $polis = Poli::with(['jadwalPraktik' => function ($q): void {
            $q->where('status_jadwal', 'Aktif')->with('dokter');
        }])->where('status_aktif', 1)->get();

        return view('antrean.display', compact('polis'));
    }

    public function pollApi(): JsonResponse
    {
        $today = today();

        $polis = Poli::where('status_aktif', 1)->get()->map(function ($poli) use ($today) {
            $jadwalIds = $poli->jadwalPraktik()->where('status_jadwal', 'Aktif')->pluck('jadwal_id');

            // Currently being examined
            $sedangDiperiksa = Pendaftaran::with(['pasien', 'jadwalPraktik.dokter'])
                ->whereIn('jadwal_id', $jadwalIds)
                ->whereDate('tanggal_kunjungan', $today)
                ->where('status_pendaftaran', 'Diperiksa')
                ->latest('pendaftaran_id')
                ->first();

            // Next in line
            $antreanBerikutnya = Pendaftaran::with('pasien')
                ->whereIn('jadwal_id', $jadwalIds)
                ->whereDate('tanggal_kunjungan', $today)
                ->where('status_pendaftaran', 'Menunggu')
                ->orderBy('nomor_antrean', 'asc')
                ->limit(3)
                ->get();

            // Total queue stats
            $totalHariIni = Pendaftaran::whereIn('jadwal_id', $jadwalIds)
                ->whereDate('tanggal_kunjungan', $today)
                ->count();

            $totalSelesai = Pendaftaran::whereIn('jadwal_id', $jadwalIds)
                ->whereDate('tanggal_kunjungan', $today)
                ->where('status_pendaftaran', 'Selesai')
                ->count();

            return [
                'poli_id' => $poli->poli_id,
                'kode_poli' => $poli->kode_poli,
                'nama_poli' => $poli->nama_poli,
                'lokasi_ruangan' => $poli->lokasi_ruangan,
                'sedang_diperiksa' => $sedangDiperiksa ? [
                    'nomor_antrean' => $sedangDiperiksa->nomor_antrean,
                    'no_rm' => $sedangDiperiksa->pasien->no_rm,
                    'nama_pasien' => $sedangDiperiksa->pasien->nama_pasien,
                    'dokter' => $sedangDiperiksa->jadwalPraktik->dokter->nama_dokter,
                ] : null,
                'antrean_berikutnya' => $antreanBerikutnya->map(fn ($item) => [
                    'nomor_antrean' => $item->nomor_antrean,
                    'nama_pasien' => $item->pasien->nama_pasien,
                ]),
                'total_hari_ini' => $totalHariIni,
                'total_selesai' => $totalSelesai,
            ];
        });

        return response()->json([
            'status' => 'success',
            'waktu' => now()->format('H:i:s'),
            'tanggal' => now()->translatedFormat('l, d F Y'),
            'data' => $polis,
        ]);
    }
}
