<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Obat extends Model
{
    public $timestamps = false;

    protected $table = 'obat';

    protected $primaryKey = 'obat_id';

    protected $fillable = [
        'kode_obat',
        'nama_obat',
        'zat_aktif',
        'golongan_obat',
        'bentuk_sediaan',
        'satuan',
        'stok_total',
        'stok_minimum',
        'harga_jual',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'stok_total' => 'integer',
            'stok_minimum' => 'integer',
            'harga_jual' => 'decimal:2',
        ];
    }

    public function batch(): HasMany
    {
        return $this->hasMany(ObatBatch::class, 'obat_id', 'obat_id');
    }

    public function resepDetail(): HasMany
    {
        return $this->hasMany(ResepDetail::class, 'obat_id', 'obat_id');
    }

    /**
     * @param  Builder<Obat>  $query
     */
    public function scopeStokMenipis(Builder $query): Builder
    {
        return $query->whereColumn('stok_total', '<=', 'stok_minimum');
    }
}
