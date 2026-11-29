<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $primaryKey = 'user_id';

    protected $fillable = [
        'nama_lengkap',
        'email',
        'password',
        'peran',
        'is_aktif',
    ];

    protected $hidden = [
        'password',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_aktif' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function dokter(): HasOne
    {
        return $this->hasOne(Dokter::class, 'user_id', 'user_id');
    }

    public function apoteker(): HasOne
    {
        return $this->hasOne(Apoteker::class, 'user_id', 'user_id');
    }

    public function pendaftaranPetugas(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'petugas_user_id', 'user_id');
    }

    public function isAdmin(): bool
    {
        return $this->peran === 'admin';
    }

    public function isLoket(): bool
    {
        return $this->peran === 'loket';
    }

    public function isDokter(): bool
    {
        return $this->peran === 'dokter';
    }

    public function isApoteker(): bool
    {
        return $this->peran === 'apoteker';
    }

    public function isManajemen(): bool
    {
        return $this->peran === 'manajemen';
    }

    /**
     * @param  string|array<int, string>  $roles
     */
    public function hasRole(string|array $roles): bool
    {
        if (is_string($roles)) {
            $roles = [$roles];
        }

        return in_array($this->peran, $roles, true);
    }

    public function getNamaPeranAttribute(): string
    {
        return match ($this->peran) {
            'admin' => 'Administrator Sistem',
            'loket' => 'Petugas Loket / Pendaftaran',
            'dokter' => 'Dokter Praktik',
            'apoteker' => 'Apoteker Penanggung Jawab',
            'manajemen' => 'Manajemen / Eksekutif',
            default => ucfirst($this->peran),
        };
    }
}
