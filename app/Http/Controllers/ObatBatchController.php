<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreObatBatchRequest;
use App\Models\Obat;
use App\Models\ObatBatch;
use App\Services\PharmacyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ObatBatchController extends Controller
{
    public function __construct(
        protected PharmacyService $pharmacyService
    ) {}

    /**
     * Tampilan monitoring batch obat dan status kedaluwarsa (Aman, Waspada < 60 hari, Expired).
     */
    public function index(Request $request): View
    {
        $status = $request->query('status', 'all');
        $search = $request->query('q');

        $query = ObatBatch::query()
            ->with('obat')
            ->orderBy('tanggal_kedaluwarsa', 'asc')
            ->orderBy('batch_id', 'asc');

        if ($search) {
            $query->where(function ($q) use ($search): void {
                $q->where('nomor_batch', 'LIKE', "%{$search}%")
                    ->orWhereHas('obat', function ($sub) use ($search): void {
                        $sub->where('nama_obat', 'LIKE', "%{$search}%")
                            ->orWhere('kode_obat', 'LIKE', "%{$search}%");
                    });
            });
        }

        if ($status === 'expired') {
            $query->where('tanggal_kedaluwarsa', '<=', today());
        } elseif ($status === 'kritis') {
            $query->where('stok_sisa', '>', 0)
                ->whereBetween('tanggal_kedaluwarsa', [today(), today()->addDays(60)]);
        } elseif ($status === 'aman') {
            $query->where('stok_sisa', '>', 0)
                ->where('tanggal_kedaluwarsa', '>', today()->addDays(60));
        }

        $batches = $query->paginate(20)->withQueryString();

        $countExpired = ObatBatch::query()->where('tanggal_kedaluwarsa', '<=', today())->where('stok_sisa', '>', 0)->count();
        $countKritis = ObatBatch::query()->where('stok_sisa', '>', 0)->whereBetween('tanggal_kedaluwarsa', [today(), today()->addDays(60)])->count();
        $countAman = ObatBatch::query()->where('stok_sisa', '>', 0)->where('tanggal_kedaluwarsa', '>', today()->addDays(60))->count();

        return view('apotek.batch.index', [
            'batches' => $batches,
            'status' => $status,
            'search' => $search,
            'countExpired' => $countExpired,
            'countKritis' => $countKritis,
            'countAman' => $countAman,
        ]);
    }

    /**
     * Form penerimaan stok batch obat baru.
     */
    public function create(Request $request): View
    {
        $selectedObatId = $request->query('obat_id');
        $obats = Obat::query()->orderBy('nama_obat', 'asc')->get();

        return view('apotek.batch.create', [
            'obats' => $obats,
            'selectedObatId' => $selectedObatId,
        ]);
    }

    /**
     * Simpan batch obat baru masuk ke inventori.
     */
    public function store(StoreObatBatchRequest $request): RedirectResponse
    {
        $batch = $this->pharmacyService->createBatch($request->validated());

        return redirect()
            ->route('apotek.batch.index')
            ->with('success', "Batch obat '{$batch->nomor_batch}' ({$batch->obat->nama_obat}) sebanyak {$batch->stok_awal} unit berhasil diterima dan stok total diperbarui.");
    }
}
