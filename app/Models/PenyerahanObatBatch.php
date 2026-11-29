<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenyerahanObatBatch extends Model
{
    public $timestamps = false;

    protected $table = 'penyerahan_obat_batch';

    protected $primaryKey = 'penyerahan_id';

    protected $fillable = [
        'resep_detail_id',
        'batch_id',
        'jumlah_diambil',
        'waktu_keluar',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jumlah_diambil' => 'integer',
            'waktu_keluar' => 'datetime',
        ];
    }

    public function resepDetail(): BelongsTo
    {
        return $this->belongsTo(ResepDetail::class, 'resep_detail_id', 'resep_detail_id');
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(ObatBatch::class, 'batch_id', 'batch_id');
    }
}
