<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pendaftaran extends Model
{
    public $timestamps = false;

    protected $table = 'pendaftaran';

    protected $primaryKey = 'pendaftaran_id';

    protected $fillable = [
        'pasien_id',
        'jadwal_id',
        'petugas_user_id',
        'tanggal_kunjungan',
        'nomor_antrean',
        'keluhan_awal',
        'status_pendaftaran',
        'waktu_daftar',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_kunjungan' => 'date',
            'nomor_antrean' => 'integer',
            'waktu_daftar' => 'datetime',
        ];
    }

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class, 'pasien_id', 'pasien_id');
    }

    public function jadwalPraktik(): BelongsTo
    {
        return $this->belongsTo(JadwalPraktik::class, 'jadwal_id', 'jadwal_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_user_id', 'user_id');
    }

    public function rekamMedis(): HasOne
    {
        return $this->hasOne(RekamMedis::class, 'pendaftaran_id', 'pendaftaran_id');
    }

    /**
     * @param  Builder<Pendaftaran>  $query
     */
    public function scopeHariIni(Builder $query): Builder
    {
        return $query->whereDate('tanggal_kunjungan', today());
    }

    /**
     * @param  Builder<Pendaftaran>  $query
     */
    public function scopeMenunggu(Builder $query): Builder
    {
        return $query->where('status_pendaftaran', 'Menunggu');
    }
}
