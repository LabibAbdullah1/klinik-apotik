<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use RuntimeException;

class RekamMedis extends Model
{
    public $timestamps = false;

    protected $table = 'rekam_medis';

    protected $primaryKey = 'rekam_medis_id';

    protected $fillable = [
        'pendaftaran_id',
        'dokter_id',
        'waktu_periksa',
        'tekanan_darah',
        'suhu_tubuh',
        'nadi',
        'berat_badan',
        'tinggi_badan',
        'anamnesis',
        'pemeriksaan_fisik',
        'tindakan_medis',
        'catatan_edukasi',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'waktu_periksa' => 'datetime',
            'suhu_tubuh' => 'decimal:1',
            'nadi' => 'integer',
            'berat_badan' => 'decimal:2',
            'tinggi_badan' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::updating(function (): void {
            throw new RuntimeException('PELANGGARAN REGULASI PMK 24/2022: Rekam medis bersifat permanen dan tidak boleh diubah atau dihapus. Gunakan modul rekam_medis_addendum.');
        });

        static::deleting(function (): void {
            throw new RuntimeException('PELANGGARAN REGULASI PMK 24/2022: Rekam medis bersifat permanen dan tidak boleh diubah atau dihapus.');
        });
    }

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'pendaftaran_id', 'pendaftaran_id');
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'dokter_id', 'dokter_id');
    }

    public function diagnosa(): HasMany
    {
        return $this->hasMany(RekamMedisDiagnosa::class, 'rekam_medis_id', 'rekam_medis_id');
    }

    public function diagnosaUtama(): HasOne
    {
        return $this->hasOne(RekamMedisDiagnosa::class, 'rekam_medis_id', 'rekam_medis_id')
            ->where('jenis_diagnosa', 'Utama');
    }

    public function diagnosaSekunder(): HasMany
    {
        return $this->hasMany(RekamMedisDiagnosa::class, 'rekam_medis_id', 'rekam_medis_id')
            ->where('jenis_diagnosa', 'Sekunder');
    }

    public function addendum(): HasMany
    {
        return $this->hasMany(RekamMedisAddendum::class, 'rekam_medis_id', 'rekam_medis_id')
            ->orderBy('waktu_addendum', 'desc');
    }

    public function resep(): HasOne
    {
        return $this->hasOne(Resep::class, 'rekam_medis_id', 'rekam_medis_id');
    }
}
