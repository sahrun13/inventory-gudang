<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model Eloquent untuk tabel transaksi stok_masuk.
 */
class StokMasuk extends Model
{
    /**
     * Nama tabel di database.
     *
     * @var string
     */
    protected $table = 'stok_masuk';

    /**
     * Primary key tabel stok_masuk.
     *
     * @var string
     */
    protected $primaryKey = 'id_masuk';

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
        'id_supplier',
        'jumlah',
        'tgl_masuk',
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
            'tgl_masuk' => 'date',
        ];
    }

    /**
     * Relasi stok masuk milik satu barang.
     */
    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }

    /**
     * Relasi stok masuk berasal dari satu supplier.
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'id_supplier', 'id_supplier');
    }

    /**
     * Relasi stok masuk dicatat oleh satu pengguna.
     */
    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_user', 'id_user');
    }
}
