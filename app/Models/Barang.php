<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Eloquent untuk tabel master barang.
 */
class Barang extends Model
{
    /**
     * Nama tabel di database.
     *
     * @var string
     */
    protected $table = 'barang';

    /**
     * Primary key tabel barang.
     *
     * @var string
     */
    protected $primaryKey = 'id_barang';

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
        'nama_barang',
        'kategori',
        'stok',
        'harga',
        'satuan',
    ];

    /**
     * Konversi tipe atribut model.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'stok' => 'integer',
            'harga' => 'decimal:2',
        ];
    }

    /**
     * Relasi satu barang memiliki banyak riwayat stok masuk.
     */
    public function stokMasuk(): HasMany
    {
        return $this->hasMany(StokMasuk::class, 'id_barang', 'id_barang');
    }

    /**
     * Relasi satu barang memiliki banyak riwayat stok keluar.
     */
    public function stokKeluar(): HasMany
    {
        return $this->hasMany(StokKeluar::class, 'id_barang', 'id_barang');
    }
}
