<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogAktivitas extends Model
{
    public $timestamps = false;

    protected $table = 'audit_log_aktivitas';

    protected $primaryKey = 'log_id';

    protected $fillable = [
        'waktu_log',
        'nama_tabel',
        'aksi',
        'record_id',
        'user_db',
        'keterangan',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'waktu_log' => 'datetime',
        ];
    }
}
