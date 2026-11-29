<?php

namespace App\Http\Controllers;

use App\Exceptions\QuotaExceededException;
use App\Http\Requests\StorePendaftaranRequest;
use App\Models\JadwalPraktik;
use App\Models\Pasien;
use App\Models\Pendaftaran;
use App\Models\Poli;
use App\Services\RegistrationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PendaftaranController extends Controller
{
    public function __construct(
        protected RegistrationService $registrationService
    ) {}

    public function index(Request $request): View
    {
        $tanggal = $request->query('tanggal', today()->toDateString());
        $poliId = $request->query('poli_id');
        $status = $request->query('status');

        $query = Pendaftaran::with(['pasien', 'jadwalPraktik.poli', 'jadwalPraktik.dokter', 'petugas'])
            ->whereDate('tanggal_kunjungan', $tanggal);

        if ($poliId) {
            $query->whereHas('jadwalPraktik', fn ($q) => $q->where('poli_id', $poliId));
        }

        if ($status) {
            $query->where('status_pendaftaran', $status);
        }

        $pendaftarans = $query->orderBy('nomor_antrean', 'asc')->paginate(15)->withQueryString();
        $polis = Poli::where('status_aktif', 1)->get();

        $stats = [
            'total' => Pendaftaran::whereDate('tanggal_kunjungan', $tanggal)->count(),
            'menunggu' => Pendaftaran::whereDate('tanggal_kunjungan', $tanggal)->where('status_pendaftaran', 'Menunggu')->count(),
            'diperiksa' => Pendaftaran::whereDate('tanggal_kunjungan', $tanggal)->where('status_pendaftaran', 'Diperiksa')->count(),
            'selesai' => Pendaftaran::whereDate('tanggal_kunjungan', $tanggal)->where('status_pendaftaran', 'Selesai')->count(),
            'batal' => Pendaftaran::whereDate('tanggal_kunjungan', $tanggal)->whereIn('status_pendaftaran', ['Batal', 'Batal_Otomatis'])->count(),
        ];

        return view('pendaftaran.index', compact('pendaftarans', 'polis', 'tanggal', 'poliId', 'status', 'stats'));
    }

    public function create(Request $request): View
    {
        $selectedPasienId = $request->query('pasien_id');
        $selectedPasien = $selectedPasienId ? Pasien::find($selectedPasienId) : null;

        $today = today();
        $jadwals = JadwalPraktik::with(['poli', 'dokter'])
            ->where('status_jadwal', 'Aktif')
            ->get()
            ->map(function ($j) use ($today) {
                $j->sisa_kuota = $this->registrationService->getSisaKuota($j->jadwal_id, $today->toDateString());

                return $j;
            });

        return view('pendaftaran.create', compact('selectedPasien', 'jadwals'));
    }

    public function store(StorePendaftaranRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $petugasId = Auth::id();

        try {
            $pendaftaran = $this->registrationService->registerPatient(
                pasienId: (int) $validated['pasien_id'],
                jadwalId: (int) $validated['jadwal_id'],
                petugasId: (int) $petugasId,
                tanggal: $validated['tanggal_kunjungan'],
                keluhan: $validated['keluhan_awal']
            );

            return redirect()->route('pendaftaran.tiket', $pendaftaran)
                ->with('success', "Pendaftaran Berhasil! Nomor Antrean Pasien: #{$pendaftaran->nomor_antrean}");
        } catch (QuotaExceededException $e) {
            return back()->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function tiket(Pendaftaran $pendaftaran): View
    {
        $pendaftaran->load(['pasien', 'jadwalPraktik.poli', 'jadwalPraktik.dokter', 'petugas']);

        return view('pendaftaran.tiket', compact('pendaftaran'));
    }

    public function batal(Pendaftaran $pendaftaran): RedirectResponse
    {
        if ($pendaftaran->status_pendaftaran !== 'Menunggu') {
            return back()->with('error', 'Hanya antrean berstatus Menunggu yang dapat dibatalkan.');
        }

        $pendaftaran->update(['status_pendaftaran' => 'Batal']);

        return back()->with('success', "Antrean #{$pendaftaran->nomor_antrean} ({$pendaftaran->pasien->nama_pasien}) telah dibatalkan.");
    }

    public function panggil(Pendaftaran $pendaftaran): RedirectResponse
    {
        $pendaftaran->update(['status_pendaftaran' => 'Diperiksa']);

        return back()->with('success', "Pasien #{$pendaftaran->nomor_antrean} dipanggil ke ruang periksa.");
    }

    public function selesai(Pendaftaran $pendaftaran): RedirectResponse
    {
        $pendaftaran->update(['status_pendaftaran' => 'Selesai']);

        return back()->with('success', "Pemeriksaan pasien #{$pendaftaran->nomor_antrean} telah selesai.");
    }

    public function searchPasienApi(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q'));

        if (strlen($q) < 2) {
            return response()->json([]);
        }

        $pasiens = Pasien::where('nama_pasien', 'like', "%{$q}%")
            ->orWhere('no_rm', 'like', "%{$q}%")
            ->orWhere('nik', 'like', "%{$q}%")
            ->limit(10)
            ->get(['pasien_id', 'no_rm', 'nik', 'nama_pasien', 'tanggal_lahir', 'jenis_kelamin', 'no_hp']);

        return response()->json($pasiens);
    }
}
