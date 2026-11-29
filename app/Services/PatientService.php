<?php

namespace App\Services;

use App\Models\Pasien;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class PatientService
{
    /**
     * Generate unique medical record number with format: RM-YYYY-XXXXX
     */
    public function generateNomorRm(): string
    {
        return DB::transaction(function (): string {
            $year = date('Y');
            $prefix = "RM-{$year}-";

            $latestPatient = Pasien::where('no_rm', 'like', "{$prefix}%")
                ->orderBy('no_rm', 'desc')
                ->lockForUpdate()
                ->first();

            if (! $latestPatient) {
                $nextSequence = 1;
            } else {
                $sequencePart = substr($latestPatient->no_rm, strlen($prefix));
                $nextSequence = ((int) $sequencePart) + 1;
            }

            return sprintf('RM-%s-%05d', $year, $nextSequence);
        });
    }

    /**
     * Search patients by Name, RM Number, NIK, or Phone Number
     *
     * @return LengthAwarePaginator<Pasien>
     */
    public function searchPatients(?string $query = null, int $perPage = 10): LengthAwarePaginator
    {
        $builder = Pasien::query();

        if ($query) {
            $trimmed = trim($query);
            $builder->where(function ($q) use ($trimmed): void {
                $q->where('nama_pasien', 'like', "%{$trimmed}%")
                    ->orWhere('no_rm', 'like', "%{$trimmed}%")
                    ->orWhere('nik', 'like', "%{$trimmed}%")
                    ->orWhere('no_hp', 'like', "%{$trimmed}%");
            });
        }

        return $builder->orderBy('pasien_id', 'desc')->paginate($perPage);
    }
}
