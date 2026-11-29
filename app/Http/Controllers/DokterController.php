<?php

namespace App\Http\Controllers;

use App\Http\Requests\DokterRequest;
use App\Models\Dokter;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DokterController extends Controller
{
    public function index(): View
    {
        $dokters = Dokter::with('user')->withCount('jadwalPraktik')->orderBy('dokter_id', 'asc')->get();

        return view('master.dokter.index', compact('dokters'));
    }

    public function create(): View
    {
        $users = User::where('peran', 'dokter')
            ->whereDoesntHave('dokter')
            ->get();

        return view('master.dokter.create', compact('users'));
    }

    public function store(DokterRequest $request): RedirectResponse
    {
        $dokter = Dokter::create($request->validated());

        return redirect()->route('admin.dokter.index')
            ->with('success', "Dokter {$dokter->nama_dokter} berhasil didaftarkan.");
    }

    public function edit(Dokter $dokter): View
    {
        $users = User::where('peran', 'dokter')
            ->where(function ($query) use ($dokter): void {
                $query->whereDoesntHave('dokter')
                    ->orWhere('user_id', $dokter->user_id);
            })
            ->get();

        return view('master.dokter.edit', compact('dokter', 'users'));
    }

    public function update(DokterRequest $request, Dokter $dokter): RedirectResponse
    {
        $dokter->update($request->validated());

        return redirect()->route('admin.dokter.index')
            ->with('success', "Data dokter {$dokter->nama_dokter} berhasil diperbarui.");
    }
}
