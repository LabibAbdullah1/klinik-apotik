<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ObatBatch extends Model
{
    public $timestamps = false;

    protected $table = 'obat_batch';

    protected $primaryKey = 'batch_id';

    protected $fillable = [
        'obat_id',
        'nomor_batch',
        'tanggal_produksi',
        'tanggal_kedaluwarsa',
        'stok_awal',
        'stok_sisa',
        'harga_beli',
        'lokasi_rak',
        'created_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_produksi' => 'date',
            'tanggal_kedaluwarsa' => 'date',
            'stok_awal' => 'integer',
            'stok_sisa' => 'integer',
            'harga_beli' => 'decimal:2',
            'created_at' => 'datetime',
        ];
    }

    public function obat(): BelongsTo
    {
        return $this->belongsTo(Obat::class, 'obat_id', 'obat_id');
    }

    public function penyerahanBatch(): HasMany
    {
        return $this->hasMany(PenyerahanObatBatch::class, 'batch_id', 'batch_id');
    }

    /**
     * Scope FEFO valid: stok sisa > 0 dan belum kedaluwarsa.
     *
     * @param  Builder<ObatBatch>  $query
     */
    public function scopeFefoValid(Builder $query): Builder
    {
        return $query->where('stok_sisa', '>', 0)
            ->where('tanggal_kedaluwarsa', '>', today())
            ->orderBy('tanggal_kedaluwarsa', 'asc')
            ->orderBy('batch_id', 'asc');
    }

    /**
     * @param  Builder<ObatBatch>  $query
     */
    public function scopeMendekatiKedaluwarsa(Builder $query, int $hari = 60): Builder
    {
        return $query->where('stok_sisa', '>', 0)
            ->whereBetween('tanggal_kedaluwarsa', [today(), today()->addDays($hari)])
            ->orderBy('tanggal_kedaluwarsa', 'asc');
    }

    public function getSisaHariAttribute(): int
    {
        return (int) today()->diffInDays(Carbon::parse($this->tanggal_kedaluwarsa), false);
    }

    public function getIsKedaluwarsaAttribute(): bool
    {
        return Carbon::parse($this->tanggal_kedaluwarsa)->isPast() || Carbon::parse($this->tanggal_kedaluwarsa)->isToday();
    }

    public function getIsMendekatiKedaluwarsaAttribute(): bool
    {
        $sisa = $this->sisa_hari;

        return $sisa > 0 && $sisa <= 60;
    }
}
