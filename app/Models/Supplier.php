<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Eloquent untuk tabel master supplier.
 */
class Supplier extends Model
{
    /**
     * Nama tabel di database.
     *
     * @var string
     */
    protected $table = 'supplier';

    /**
     * Primary key tabel supplier.
     *
     * @var string
     */
    protected $primaryKey = 'id_supplier';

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
        'nama_supplier',
        'alamat',
        'no_hp',
    ];

    /**
     * Relasi satu supplier memiliki banyak transaksi stok masuk.
     */
    public function stokMasuk(): HasMany
    {
        return $this->hasMany(StokMasuk::class, 'id_supplier', 'id_supplier');
    }
}
