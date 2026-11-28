<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model Eloquent untuk tabel transaksi stok_keluar.
 */
class StokKeluar extends Model
{
    /**
     * Nama tabel di database.
     *
     * @var string
     */
    protected $table = 'stok_keluar';

    /**
     * Primary key tabel stok_keluar.
     *
     * @var string
     */
    protected $primaryKey = 'id_keluar';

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
        'id_barang',
        'jumlah',
        'tgl_keluar',
        'keterangan',
        'id_user',
    ];

    /**
     * Konversi tipe atribut model.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'tgl_keluar' => 'date',
        ];
    }

    /**
     * Relasi stok keluar milik satu barang.
     */
    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }

    /**
     * Relasi stok keluar dicatat oleh satu pengguna.
     */
    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_user', 'id_user');
    }
}
