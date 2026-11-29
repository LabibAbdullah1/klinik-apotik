<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Resep extends Model
{
    public $timestamps = false;

    protected $table = 'resep';

    protected $primaryKey = 'resep_id';

    protected $fillable = [
        'rekam_medis_id',
        'no_resep',
        'tanggal_resep',
        'status_resep',
        'apoteker_id',
        'waktu_serah',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_resep' => 'datetime',
            'waktu_serah' => 'datetime',
        ];
    }

    public function rekamMedis(): BelongsTo
    {
        return $this->belongsTo(RekamMedis::class, 'rekam_medis_id', 'rekam_medis_id');
    }

    public function apoteker(): BelongsTo
    {
        return $this->belongsTo(Apoteker::class, 'apoteker_id', 'apoteker_id');
    }

    public function detail(): HasMany
    {
        return $this->hasMany(ResepDetail::class, 'resep_id', 'resep_id');
    }

    /**
     * @param  Builder<Resep>  $query
     */
    public function scopeMenungguObat(Builder $query): Builder
    {
        return $query->where('status_resep', 'Menunggu_Obat');
    }

    /**
     * @param  Builder<Resep>  $query
     */
    public function scopeDiserahkan(Builder $query): Builder
    {
        return $query->where('status_resep', 'Diserahkan');
    }
}
