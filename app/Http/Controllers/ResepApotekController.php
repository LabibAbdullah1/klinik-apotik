<?php

namespace App\Http\Controllers;

use App\Exceptions\PharmacyException;
use App\Http\Requests\StoreResepRequest;
use App\Models\Apoteker;
use App\Models\Obat;
use App\Models\RekamMedis;
use App\Models\Resep;
use App\Services\PharmacyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ResepApotekController extends Controller
{
    public function __construct(
        protected PharmacyService $pharmacyService
    ) {}

    /**
     * Tampilan antrean resep masuk apotek & penyerahan obat FEFO.
     */
    public function antrean(Request $request): View
    {
        $tanggal = $request->query('tanggal', Carbon::today()->toDateString());

        $resepMenunggu = Resep::query()
            ->with([
                'rekamMedis.pendaftaran.pasien',
                'rekamMedis.pendaftaran.jadwalPraktik.poli',
                'rekamMedis.dokter',
                'detail.obat',
            ])
            ->menungguObat()
            ->whereDate('tanggal_resep', $tanggal)
            ->orderBy('resep_id', 'asc')
            ->get();

        $resepDiserahkan = Resep::query()
            ->with([
                'rekamMedis.pendaftaran.pasien',
                'rekamMedis.dokter',
                'apoteker',
                'detail.penyerahanBatch.batch',
            ])
            ->where('status_resep', 'Diserahkan')
            ->whereDate('tanggal_resep', $tanggal)
            ->orderBy('waktu_serah', 'desc')
            ->limit(20)
            ->get();

        return view('apotek.resep.index', [
            'resepMenunggu' => $resepMenunggu,
            'resepDiserahkan' => $resepDiserahkan,
            'tanggal' => $tanggal,
        ]);
    }

    /**
     * Telaah klinis resep oleh Apoteker dengan pratinjau alokasi batch FEFO.
     */
    public function telaah(Resep $resep): View
    {
        $resep->load([
            'rekamMedis.pendaftaran.pasien',
            'rekamMedis.pendaftaran.jadwalPraktik.poli',
            'rekamMedis.dokter',
            'rekamMedis.diagnosaUtama.icd',
            'detail.obat',
        ]);

        $previewFefo = $this->pharmacyService->previewFefoAllocation($resep);

        $seluruhStokTersedia = true;
        foreach ($previewFefo as $item) {
            if (! $item['stok_cukup']) {
                $seluruhStokTersedia = false;
                break;
            }
        }

        return view('apotek.resep.telaah', [
            'resep' => $resep,
            'pasien' => $resep->rekamMedis->pendaftaran->pasien,
            'previewFefo' => $previewFefo,
            'seluruhStokTersedia' => $seluruhStokTersedia,
        ]);
    }

    /**
     * Eksekusi penyerahan resep FEFO Multi-Batch.
     */
    public function dispensasi(Resep $resep): RedirectResponse
    {
        $user = Auth::user();
        $apotekerId = $user?->apoteker?->apoteker_id;

        if (! $apotekerId) {
            $defaultApoteker = Apoteker::first();
            $apotekerId = $defaultApoteker ? $defaultApoteker->apoteker_id : 1;
        }

        try {
            $this->pharmacyService->dispenseFefo($resep, (int) $apotekerId);

            return redirect()
                ->route('apotek.resep.etiket', $resep)
                ->with('success', "Dispensasi obat FEFO untuk resep {$resep->no_resep} berhasil diserahkan dan stok batch telah dipotong.");
        } catch (PharmacyException $e) {
            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Halaman cetak etiket obat & struk penyerahan ramah printer thermal.
     */
    public function etiket(Resep $resep): View
    {
        $resep->load([
            'rekamMedis.pendaftaran.pasien',
            'rekamMedis.pendaftaran.jadwalPraktik.poli',
            'rekamMedis.dokter',
            'apoteker',
            'detail.obat',
            'detail.penyerahanBatch.batch',
        ]);

        return view('apotek.resep.etiket', [
            'resep' => $resep,
            'pasien' => $resep->rekamMedis->pendaftaran->pasien,
            'details' => $resep->detail,
        ]);
    }

    /**
     * Form penulisan resep oleh Dokter dari bilik pemeriksaan RME.
     */
    public function createResep(RekamMedis $rekamMedis): View|RedirectResponse
    {
        if ($rekamMedis->resep()->exists()) {
            return redirect()
                ->route('rekam-medis.show', $rekamMedis)
                ->with('info', 'Pemeriksaan ini sudah memiliki resep obat terkait.');
        }

        $rekamMedis->load([
            'pendaftaran.pasien',
            'dokter',
            'diagnosaUtama.icd',
        ]);

        $obats = Obat::query()
            ->where('stok_total', '>', 0)
            ->orderBy('nama_obat', 'asc')
            ->get();

        return view('dokter.resep-create', [
            'rekamMedis' => $rekamMedis,
            'pasien' => $rekamMedis->pendaftaran->pasien,
            'obats' => $obats,
        ]);
    }

    /**
     * Simpan resep baru dari dokter.
     */
    public function storeResep(StoreResepRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        try {
            $resep = $this->pharmacyService->createResep(
                (int) $validated['rekam_medis_id'],
                $validated['items']
            );

            return redirect()
                ->route('rekam-medis.show', $validated['rekam_medis_id'])
                ->with('success', "Resep elektronik ({$resep->no_resep}) berhasil diterbitkan dan masuk ke antrean farmasi apotek.");
        } catch (PharmacyException $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
}
