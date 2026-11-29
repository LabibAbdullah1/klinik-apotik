<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pasien extends Model
{
    public $timestamps = false;

    protected $table = 'pasien';

    protected $primaryKey = 'pasien_id';

    protected $fillable = [
        'no_rm',
        'nik',
        'nama_pasien',
        'tanggal_lahir',
        'jenis_kelamin',
        'golongan_darah',
        'alamat',
        'kelurahan',
        'kecamatan',
        'kota',
        'no_hp',
        'riwayat_alergi',
        'created_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'created_at' => 'datetime',
        ];
    }

    public function pendaftaran(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'pasien_id', 'pasien_id');
    }

    public function getNikMaskedAttribute(): string
    {
        if (strlen($this->nik) < 8) {
            return $this->nik;
        }

        return substr($this->nik, 0, 4) . '********' . substr($this->nik, -4);
    }

    public function getNoHpMaskedAttribute(): string
    {
        if (strlen($this->no_hp) < 7) {
            return $this->no_hp;
        }

        return substr($this->no_hp, 0, 4) . '****' . substr($this->no_hp, -3);
    }

    public function getUsiaTahunAttribute(): int
    {
        return Carbon::parse($this->tanggal_lahir)->age;
    }
}
