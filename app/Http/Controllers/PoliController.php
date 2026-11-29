<?php

namespace App\Http\Controllers;

use App\Http\Requests\PoliRequest;
use App\Models\Poli;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PoliController extends Controller
{
    public function index(): View
    {
        $polis = Poli::withCount('jadwalPraktik')->orderBy('poli_id', 'asc')->get();

        return view('master.poli.index', compact('polis'));
    }

    public function create(): View
    {
        return view('master.poli.create');
    }

    public function store(PoliRequest $request): RedirectResponse
    {
        $poli = Poli::create($request->validated());

        return redirect()->route('admin.poli.index')
            ->with('success', "Poli {$poli->nama_poli} berhasil ditambahkan.");
    }

    public function edit(Poli $poli): View
    {
        return view('master.poli.edit', compact('poli'));
    }

    public function update(PoliRequest $request, Poli $poli): RedirectResponse
    {
        $poli->update($request->validated());

        return redirect()->route('admin.poli.index')
            ->with('success', "Data Poli {$poli->nama_poli} berhasil diperbarui.");
    }
}
