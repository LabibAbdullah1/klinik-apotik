<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAddendumRequest;
use App\Http\Requests\StoreRekamMedisRequest;
use App\Models\Pendaftaran;
use App\Models\Poli;
use App\Models\RekamMedis;
use App\Services\IcdHierarchyService;
use App\Services\MedicalRecordService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PoliPemeriksaanController extends Controller
{
    public function __construct(
        protected MedicalRecordService $medicalRecordService,
        protected IcdHierarchyService $icdHierarchyService
    ) {}

    /**
     * Tampilan daftar antrean poli pemeriksaan dokter.
     */
    public function antrean(Request $request): View
    {
        $user = Auth::user();
        $dokter = $user?->dokter;
        $tanggal = $request->query('tanggal', Carbon::today()->toDateString());
        $poliId = $request->query('poli_id');

        $query = Pendaftaran::query()
            ->with(['pasien', 'jadwalPraktik.poli', 'jadwalPraktik.dokter', 'rekamMedis'])
            ->whereDate('tanggal_kunjungan', $tanggal);

        // Jika login sebagai dokter, prioritaskan antrean dokter tersebut
        if ($dokter) {
            $query->whereHas('jadwalPraktik', function ($q) use ($dokter): void {
                $q->where('dokter_id', $dokter->dokter_id);
            });
        } elseif ($poliId) {
            $query->whereHas('jadwalPraktik', function ($q) use ($poliId): void {
                $q->where('poli_id', (int) $poliId);
            });
        }

        $antreanList = (clone $query)
            ->whereIn('status_pendaftaran', ['Menunggu', 'Diperiksa'])
            ->orderByRaw("CASE WHEN status_pendaftaran = 'Diperiksa' THEN 1 ELSE 2 END")
            ->orderBy('nomor_antrean', 'asc')
            ->get();

        $selesaiList = (clone $query)
            ->where('status_pendaftaran', 'Selesai')
            ->orderBy('nomor_antrean', 'desc')
            ->limit(20)
            ->get();

        $daftarPoli = Poli::query()->where('status_aktif', true)->orderBy('nama_poli')->get();

        return view('dokter.antrean', [
            'antreanList' => $antreanList,
            'selesaiList' => $selesaiList,
            'tanggal' => $tanggal,
            'poliId' => $poliId,
            'daftarPoli' => $daftarPoli,
            'dokter' => $dokter,
        ]);
    }

    /**
     * Mulai proses pemeriksaan pasien (mengubah status menjadi 'Diperiksa').
     */
    public function mulaiPeriksa(Pendaftaran $pendaftaran): RedirectResponse
    {
        if ($pendaftaran->status_pendaftaran === 'Menunggu') {
            $pendaftaran->update(['status_pendaftaran' => 'Diperiksa']);
        }

        return redirect()->route('poli.periksa', $pendaftaran);
    }

    /**
     * Form pemeriksaan medis (SOAP + Tanda Vital + ICD-10).
     */
    public function periksa(Pendaftaran $pendaftaran): View|RedirectResponse
    {
        // Jika sudah memiliki rekam medis, langsung arahkan ke resume medis
        if ($pendaftaran->rekamMedis) {
            return redirect()
                ->route('rekam-medis.show', $pendaftaran->rekamMedis)
                ->with('info', 'Pemeriksaan untuk pendaftaran ini sudah selesai dan tersimpan secara permanen.');
        }

        $pendaftaran->load(['pasien', 'jadwalPraktik.poli', 'jadwalPraktik.dokter']);

        // Ambil riwayat rekam medis terdahulu pasien untuk rujukan dokter
        $riwayatMedis = RekamMedis::query()
            ->with(['diagnosa.icd', 'dokter', 'addendum'])
            ->whereHas('pendaftaran', function ($q) use ($pendaftaran): void {
                $q->where('pasien_id', $pendaftaran->pasien_id)
                    ->where('pendaftaran_id', '!=', $pendaftaran->pendaftaran_id);
            })
            ->orderBy('waktu_periksa', 'desc')
            ->limit(10)
            ->get();

        $babs = $this->icdHierarchyService->getBabs();

        return view('dokter.periksa', [
            'pendaftaran' => $pendaftaran,
            'pasien' => $pendaftaran->pasien,
            'riwayatMedis' => $riwayatMedis,
            'babs' => $babs,
        ]);
    }

    /**
     * Simpan data rekam medis permanen (Append-Only PMK 24/2022).
     */
    public function store(StoreRekamMedisRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $pendaftaran = Pendaftaran::with('jadwalPraktik')->findOrFail($validated['pendaftaran_id']);

        $user = Auth::user();
        $dokterId = $user?->dokter?->dokter_id ?? $pendaftaran->jadwalPraktik->dokter_id;

        try {
            $rekamMedis = $this->medicalRecordService->storeMedicalRecord($validated, (int) $dokterId, $pendaftaran);

            return redirect()
                ->route('rekam-medis.show', $rekamMedis)
                ->with('success', 'Rekam Medis Elektronik (RME) berhasil dicatat dan dikunci permanen sesuai regulasi PMK 24/2022.');
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan rekam medis: ' . $e->getMessage());
        }
    }

    /**
     * Tampilan Ringkasan Klinis Rekam Medis (Read-Only & Append-Only).
     * Sesuai regulasi: Tidak menyediakan aksi Ubah (PUT/PATCH) atau Hapus (DELETE).
     */
    public function show(RekamMedis $rekamMedis): View
    {
        $rekamMedis->load([
            'pendaftaran.pasien',
            'pendaftaran.jadwalPraktik.poli',
            'dokter',
            'diagnosa.icd',
            'addendum.dokter',
        ]);

        return view('dokter.rekam-medis-show', [
            'rekamMedis' => $rekamMedis,
            'pendaftaran' => $rekamMedis->pendaftaran,
            'pasien' => $rekamMedis->pendaftaran->pasien,
            'diagnosaUtama' => $rekamMedis->diagnosaUtama,
            'diagnosaSekunder' => $rekamMedis->diagnosaSekunder,
            'addendums' => $rekamMedis->addendum,
        ]);
    }

    /**
     * Tambahkan catatan addendum koreksi medis resmi.
     */
    public function storeAddendum(StoreAddendumRequest $request, RekamMedis $rekamMedis): RedirectResponse
    {
        $validated = $request->validated();
        $user = Auth::user();
        $dokterId = $user?->dokter?->dokter_id ?? $rekamMedis->dokter_id;

        try {
            $this->medicalRecordService->createAddendum(
                $rekamMedis,
                (int) $dokterId,
                $validated['alasan_koreksi'],
                $validated['catatan_koreksi']
            );

            return redirect()
                ->route('rekam-medis.show', $rekamMedis)
                ->with('success', 'Addendum koreksi rekam medis berhasil dicatat secara resmi ke log audit klinis.');
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan addendum: ' . $e->getMessage());
        }
    }

    /**
     * API JSON: Mengambil data hierarki ICD-10 (Bab -> Blok -> Kategori).
     */
    public function apiIcdHierarchy(Request $request): JsonResponse
    {
        $type = $request->query('type', 'bab');
        $parentId = (int) $request->query('parent_id', 0);

        $data = match ($type) {
            'blok' => $this->icdHierarchyService->getBloks($parentId),
            'kategori' => $this->icdHierarchyService->getKategoris($parentId),
            default => $this->icdHierarchyService->getBabs(),
        };

        return response()->json([
            'status' => 'success',
            'type' => $type,
            'data' => $data,
        ]);
    }

    /**
     * API JSON: Pencarian cepat ICD-10 untuk autocomplete.
     */
    public function apiIcdSearch(Request $request): JsonResponse
    {
        $q = (string) $request->query('q', '');
        $results = $this->icdHierarchyService->search($q);

        return response()->json([
            'status' => 'success',
            'query' => $q,
            'data' => $results,
        ]);
    }
}
