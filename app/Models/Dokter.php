<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dokter extends Model
{
    public $timestamps = false;

    protected $table = 'dokter';

    protected $primaryKey = 'dokter_id';

    protected $fillable = [
        'user_id',
        'no_str',
        'no_sip',
        'nama_dokter',
        'spesialisasi',
        'no_telepon',
        'status_aktif',
        'created_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status_aktif' => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function jadwalPraktik(): HasMany
    {
        return $this->hasMany(JadwalPraktik::class, 'dokter_id', 'dokter_id');
    }

    public function rekamMedis(): HasMany
    {
        return $this->hasMany(RekamMedis::class, 'dokter_id', 'dokter_id');
    }
}
