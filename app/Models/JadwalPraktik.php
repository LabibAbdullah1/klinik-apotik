<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JadwalPraktik extends Model
{
    public $timestamps = false;

    protected $table = 'jadwal_praktik';

    protected $primaryKey = 'jadwal_id';

    protected $fillable = [
        'poli_id',
        'dokter_id',
        'hari_praktik',
        'jam_mulai',
        'jam_selesai',
        'kuota_harian',
        'status_jadwal',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'kuota_harian' => 'integer',
        ];
    }

    public function poli(): BelongsTo
    {
        return $this->belongsTo(Poli::class, 'poli_id', 'poli_id');
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'dokter_id', 'dokter_id');
    }

    public function pendaftaran(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'jadwal_id', 'jadwal_id');
    }

    /**
     * @param  Builder<JadwalPraktik>  $query
     */
    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status_jadwal', 'Aktif');
    }
}
