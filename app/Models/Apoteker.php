<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Apoteker extends Model
{
    public $timestamps = false;

    protected $table = 'apoteker';

    protected $primaryKey = 'apoteker_id';

    protected $fillable = [
        'user_id',
        'no_stra',
        'no_sipa',
        'nama_apoteker',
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

    public function resep(): HasMany
    {
        return $this->hasMany(Resep::class, 'apoteker_id', 'apoteker_id');
    }
}
