<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RekamMedisDiagnosa extends Model
{
    public $timestamps = false;

    protected $table = 'rekam_medis_diagnosa';

    protected $primaryKey = 'rm_diagnosa_id';

    protected $fillable = [
        'rekam_medis_id',
        'icd_id',
        'jenis_diagnosa',
        'keterangan',
    ];

    public function rekamMedis(): BelongsTo
    {
        return $this->belongsTo(RekamMedis::class, 'rekam_medis_id', 'rekam_medis_id');
    }

    public function icd(): BelongsTo
    {
        return $this->belongsTo(MasterIcd10::class, 'icd_id', 'icd_id');
    }
}
