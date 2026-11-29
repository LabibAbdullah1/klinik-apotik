<?php

namespace App\Http\Controllers;

use App\Http\Requests\JadwalPraktikRequest;
use App\Models\Dokter;
use App\Models\JadwalPraktik;
use App\Models\Poli;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class JadwalPraktikController extends Controller
{
    public function index(): View
    {
        $jadwals = JadwalPraktik::with(['poli', 'dokter'])
            ->orderBy('poli_id', 'asc')
            ->orderBy('hari_praktik', 'asc')
            ->get();

        return view('master.jadwal.index', compact('jadwals'));
    }

    public function create(): View
    {
        $polis = Poli::where('status_aktif', 1)->get();
        $dokters = Dokter::where('status_aktif', 1)->get();

        return view('master.jadwal.create', compact('polis', 'dokters'));
    }

    public function store(JadwalPraktikRequest $request): RedirectResponse
    {
        $jadwal = JadwalPraktik::create($request->validated());

        return redirect()->route('admin.jadwal.index')
            ->with('success', "Jadwal praktik {$jadwal->poli->nama_poli} ({$jadwal->hari_praktik}) berhasil ditambahkan.");
    }

    public function edit(JadwalPraktik $jadwal): View
    {
        $polis = Poli::where('status_aktif', 1)->get();
        $dokters = Dokter::where('status_aktif', 1)->get();

        return view('master.jadwal.edit', compact('jadwal', 'polis', 'dokters'));
    }

    public function update(JadwalPraktikRequest $request, JadwalPraktik $jadwal): RedirectResponse
    {
        $jadwal->update($request->validated());

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal praktik berhasil diperbarui.');
    }
}
