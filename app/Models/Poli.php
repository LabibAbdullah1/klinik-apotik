<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Poli extends Model
{
    public $timestamps = false;

    protected $table = 'poli';

    protected $primaryKey = 'poli_id';

    protected $fillable = [
        'kode_poli',
        'nama_poli',
        'lokasi_ruangan',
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

    public function jadwalPraktik(): HasMany
    {
        return $this->hasMany(JadwalPraktik::class, 'poli_id', 'poli_id');
    }
}
