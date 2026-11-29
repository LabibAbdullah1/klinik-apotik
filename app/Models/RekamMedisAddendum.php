<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RekamMedisAddendum extends Model
{
    public $timestamps = false;

    protected $table = 'rekam_medis_addendum';

    protected $primaryKey = 'addendum_id';

    protected $fillable = [
        'rekam_medis_id',
        'dokter_id',
        'waktu_addendum',
        'alasan_koreksi',
        'catatan_koreksi',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'waktu_addendum' => 'datetime',
        ];
    }

    public function rekamMedis(): BelongsTo
    {
        return $this->belongsTo(RekamMedis::class, 'rekam_medis_id', 'rekam_medis_id');
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'dokter_id', 'dokter_id');
    }
}
