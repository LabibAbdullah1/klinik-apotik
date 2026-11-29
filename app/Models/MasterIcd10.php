<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MasterIcd10 extends Model
{
    public $timestamps = false;

    protected $table = 'master_icd10';

    protected $primaryKey = 'icd_id';

    protected $fillable = [
        'parent_id',
        'kode_icd',
        'nama_penyakit',
        'tingkat',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id', 'icd_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id', 'icd_id');
    }

    public function diagnosa(): HasMany
    {
        return $this->hasMany(RekamMedisDiagnosa::class, 'icd_id', 'icd_id');
    }

    /**
     * @param  Builder<MasterIcd10>  $query
     */
    public function scopeBab(Builder $query): Builder
    {
        return $query->where('tingkat', 'Bab');
    }

    /**
     * @param  Builder<MasterIcd10>  $query
     */
    public function scopeBlok(Builder $query): Builder
    {
        return $query->where('tingkat', 'Blok');
    }

    /**
     * @param  Builder<MasterIcd10>  $query
     */
    public function scopeKategori(Builder $query): Builder
    {
        return $query->where('tingkat', 'Kategori');
    }
}
