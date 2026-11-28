<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Model Eloquent untuk tabel pengguna (autentikasi & otorisasi berbasis role).
 */
class Pengguna extends Authenticatable
{
    /**
     * Nama tabel di database.
     *
     * @var string
     */
    protected $table = 'pengguna';

    /**
     * Primary key tabel pengguna.
     *
     * @var string
     */
    protected $primaryKey = 'id_user';

    /**
     * Menonaktifkan kolom timestamp created_at dan updated_at.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'password',
        'role',
    ];

    /**
     * Atribut yang disembunyikan saat serialisasi.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
    ];

    /**
     * Konversi tipe atribut model.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * Nonaktifkan kolom remember_token karena tabel pengguna tidak memilikinya.
     */
    public function getRememberTokenName(): ?string
    {
        return null;
    }

    /**
     * Relasi satu pengguna memiliki banyak transaksi stok masuk.
     */
    public function stokMasuk(): HasMany
    {
        return $this->hasMany(StokMasuk::class, 'id_user', 'id_user');
    }

    /**
     * Relasi satu pengguna memiliki banyak transaksi stok keluar.
     */
    public function stokKeluar(): HasMany
    {
        return $this->hasMany(StokKeluar::class, 'id_user', 'id_user');
    }

    /**
     * Cek apakah pengguna memiliki role admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Cek apakah pengguna memiliki role pimpinan.
     */
    public function isPimpinan(): bool
    {
        return $this->role === 'pimpinan';
    }
}
