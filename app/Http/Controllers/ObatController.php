<?php

namespace App\Http\Controllers;

use App\Http\Requests\ObatRequest;
use App\Models\AuditLogAktivitas;
use App\Models\Obat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ObatController extends Controller
{
    /**
     * Tampilan daftar inventori master obat.
     */
    public function index(Request $request): View
    {
        $search = $request->query('q');
        $golongan = $request->query('golongan');
        $stokMenipis = $request->boolean('stok_menipis');

        $query = Obat::query()
            ->withCount('batch')
            ->orderBy('nama_obat', 'asc');

        if ($search) {
            $query->where(function ($q) use ($search): void {
                $q->where('nama_obat', 'LIKE', "%{$search}%")
                    ->orWhere('kode_obat', 'LIKE', "%{$search}%")
                    ->orWhere('zat_aktif', 'LIKE', "%{$search}%");
            });
        }

        if ($golongan) {
            $query->where('golongan_obat', $golongan);
        }

        if ($stokMenipis) {
            $query->stokMenipis();
        }

        $obats = $query->paginate(15)->withQueryString();

        return view('apotek.obat.index', [
            'obats' => $obats,
            'search' => $search,
            'golongan' => $golongan,
            'stokMenipis' => $stokMenipis,
            'golonganOptions' => ['Bebas', 'Bebas Terbatas', 'Keras', 'Psikotropika', 'Narkotika'],
        ]);
    }

    /**
     * Form tambah master obat baru.
     */
    public function create(): View
    {
        return view('apotek.obat.create', [
            'golonganOptions' => ['Bebas', 'Bebas Terbatas', 'Keras', 'Psikotropika', 'Narkotika'],
            'satuanOptions' => ['Tablet', 'Kapsul', 'Kaplet', 'Sirup Botol', 'Salep Tube', 'Vial', 'Ampul', 'Tetes Botol'],
            'bentukSediaanOptions' => ['Tablet', 'Kapsul', 'Kaplet', 'Sirup', 'Suspensi', 'Injeksi', 'Salep / Krim', 'Tetes Mata / Telinga'],
        ]);
    }

    /**
     * Simpan master obat baru.
     */
    public function store(ObatRequest $request): RedirectResponse
    {
        $obat = Obat::create($request->validated());

        AuditLogAktivitas::create([
            'waktu_log' => now(),
            'nama_tabel' => 'obat',
            'aksi' => 'INSERT',
            'record_id' => (string) $obat->obat_id,
            'user_db' => Auth::user()?->email ?? 'system',
            'keterangan' => "Pendaftaran master obat baru: {$obat->nama_obat} ({$obat->kode_obat}).",
        ]);

        return redirect()
            ->route('apotek.obat.index')
            ->with('success', "Master obat '{$obat->nama_obat}' berhasil ditambahkan.");
    }

    /**
     * Form edit master obat.
     */
    public function edit(Obat $obat): View
    {
        return view('apotek.obat.edit', [
            'obat' => $obat,
            'golonganOptions' => ['Bebas', 'Bebas Terbatas', 'Keras', 'Psikotropika', 'Narkotika'],
            'satuanOptions' => ['Tablet', 'Kapsul', 'Kaplet', 'Sirup Botol', 'Salep Tube', 'Vial', 'Ampul', 'Tetes Botol'],
            'bentukSediaanOptions' => ['Tablet', 'Kapsul', 'Kaplet', 'Sirup', 'Suspensi', 'Injeksi', 'Salep / Krim', 'Tetes Mata / Telinga'],
        ]);
    }

    /**
     * Perbarui data master obat.
     */
    public function update(ObatRequest $request, Obat $obat): RedirectResponse
    {
        $obat->update($request->validated());

        AuditLogAktivitas::create([
            'waktu_log' => now(),
            'nama_tabel' => 'obat',
            'aksi' => 'UPDATE',
            'record_id' => (string) $obat->obat_id,
            'user_db' => Auth::user()?->email ?? 'system',
            'keterangan' => "Pembaruan informasi master obat: {$obat->nama_obat}.",
        ]);

        return redirect()
            ->route('apotek.obat.index')
            ->with('success', "Data obat '{$obat->nama_obat}' berhasil diperbarui.");
    }
}
