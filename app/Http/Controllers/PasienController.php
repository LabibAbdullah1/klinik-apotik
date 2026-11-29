<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePasienRequest;
use App\Http\Requests\UpdatePasienRequest;
use App\Models\Pasien;
use App\Services\PatientService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PasienController extends Controller
{
    public function __construct(
        protected PatientService $patientService
    ) {}

    public function index(Request $request): View
    {
        $search = $request->query('q');
        $pasienList = $this->patientService->searchPatients($search, 10);

        return view('master.pasien.index', compact('pasienList', 'search'));
    }

    public function create(): View
    {
        $suggestedNoRm = $this->patientService->generateNomorRm();

        return view('master.pasien.create', compact('suggestedNoRm'));
    }

    public function store(StorePasienRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['no_rm'] = $this->patientService->generateNomorRm();

        $pasien = Pasien::create($validated);

        return redirect()->route('pasien.show', $pasien)
            ->with('success', "Pasien {$pasien->nama_pasien} berhasil didaftarkan dengan Nomor RM: {$pasien->no_rm}.");
    }

    public function show(Pasien $pasien): View
    {
        $riwayatKunjungan = $pasien->pendaftaran()
            ->with(['jadwalPraktik.poli', 'jadwalPraktik.dokter', 'rekamMedis.diagnosaUtama.icd'])
            ->orderBy('tanggal_kunjungan', 'desc')
            ->orderBy('pendaftaran_id', 'desc')
            ->paginate(10);

        return view('master.pasien.show', compact('pasien', 'riwayatKunjungan'));
    }

    public function edit(Pasien $pasien): View
    {
        return view('master.pasien.edit', compact('pasien'));
    }

    public function update(UpdatePasienRequest $request, Pasien $pasien): RedirectResponse
    {
        $pasien->update($request->validated());

        return redirect()->route('pasien.show', $pasien)
            ->with('success', "Data pasien {$pasien->nama_pasien} berhasil diperbarui.");
    }
}
