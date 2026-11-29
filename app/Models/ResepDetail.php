<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ResepDetail extends Model
{
    public $timestamps = false;

    protected $table = 'resep_detail';

    protected $primaryKey = 'resep_detail_id';

    protected $fillable = [
        'resep_id',
        'obat_id',
        'jumlah_diminta',
        'aturan_pakai',
        'catatan_racikan',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jumlah_diminta' => 'integer',
        ];
    }

    public function resep(): BelongsTo
    {
        return $this->belongsTo(Resep::class, 'resep_id', 'resep_id');
    }

    public function obat(): BelongsTo
    {
        return $this->belongsTo(Obat::class, 'obat_id', 'obat_id');
    }

    public function penyerahanBatch(): HasMany
    {
        return $this->hasMany(PenyerahanObatBatch::class, 'resep_detail_id', 'resep_detail_id');
    }
}
