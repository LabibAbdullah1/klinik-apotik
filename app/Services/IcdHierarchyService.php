<?php

namespace App\Services;

use App\Models\MasterIcd10;
use Illuminate\Database\Eloquent\Collection;

class IcdHierarchyService
{
    /**
     * Ambil seluruh data ICD-10 tingkat Bab.
     *
     * @return Collection<int, MasterIcd10>
     */
    public function getBabs(): Collection
    {
        return MasterIcd10::query()
            ->bab()
            ->orderBy('kode_icd', 'asc')
            ->get();
    }

    /**
     * Ambil data ICD-10 tingkat Blok berdasarkan parent Bab ID.
     *
     * @return Collection<int, MasterIcd10>
     */
    public function getBloks(int $babId): Collection
    {
        return MasterIcd10::query()
            ->blok()
            ->where('parent_id', $babId)
            ->orderBy('kode_icd', 'asc')
            ->get();
    }

    /**
     * Ambil data ICD-10 tingkat Kategori berdasarkan parent Blok ID.
     *
     * @return Collection<int, MasterIcd10>
     */
    public function getKategoris(int $blokId): Collection
    {
        return MasterIcd10::query()
            ->kategori()
            ->where('parent_id', $blokId)
            ->orderBy('kode_icd', 'asc')
            ->get();
    }

    /**
     * Pencarian cepat ICD-10 berdasarkan kode atau nama penyakit.
     *
     * @return array<int, array{
     *     icd_id: int,
     *     kode_icd: string,
     *     nama_penyakit: string,
     *     tingkat: string,
     *     path: string
     * }>
     */
    public function search(string $query, int $limit = 15): array
    {
        $cleanQuery = trim($query);
        if ($cleanQuery === '') {
            return [];
        }

        $results = MasterIcd10::query()
            ->with(['parent.parent'])
            ->where(function ($q) use ($cleanQuery): void {
                $q->where('kode_icd', 'LIKE', "%{$cleanQuery}%")
                    ->orWhere('nama_penyakit', 'LIKE', "%{$cleanQuery}%");
            })
            ->orderByRaw("CASE WHEN tingkat = 'Kategori' THEN 1 WHEN tingkat = 'Blok' THEN 2 ELSE 3 END")
            ->orderBy('kode_icd', 'asc')
            ->limit($limit)
            ->get();

        return $results->map(function (MasterIcd10 $item): array {
            $pathParts = [];
            if ($item->parent?->parent) {
                $pathParts[] = $item->parent->parent->kode_icd;
            }
            if ($item->parent) {
                $pathParts[] = $item->parent->kode_icd;
            }
            $pathParts[] = $item->kode_icd;

            return [
                'icd_id' => $item->icd_id,
                'kode_icd' => $item->kode_icd,
                'nama_penyakit' => $item->nama_penyakit,
                'tingkat' => $item->tingkat,
                'path' => implode(' → ', $pathParts),
            ];
        })->all();
    }
}
