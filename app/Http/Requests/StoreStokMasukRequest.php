<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi permintaan pencatatan transaksi stok masuk baru.
 */
class StoreStokMasukRequest extends FormRequest
{
    /**
     * Tentukan apakah pengguna berhak membuat permintaan ini.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Aturan validasi untuk transaksi stok masuk.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'id_barang' => ['required', 'integer', 'exists:barang,id_barang'],
            'id_supplier' => ['required', 'integer', 'exists:supplier,id_supplier'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'tgl_masuk' => ['required', 'date'],
        ];
    }

    /**
     * Pesan kesalahan validasi dalam Bahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'id_barang.required' => 'Barang wajib dipilih.',
            'id_barang.integer' => 'Barang yang dipilih tidak valid.',
            'id_barang.exists' => 'Barang yang dipilih tidak ditemukan.',
            'id_supplier.required' => 'Supplier wajib dipilih.',
            'id_supplier.integer' => 'Supplier yang dipilih tidak valid.',
            'id_supplier.exists' => 'Supplier yang dipilih tidak ditemukan.',
            'jumlah.required' => 'Jumlah stok masuk wajib diisi.',
            'jumlah.integer' => 'Jumlah stok masuk harus berupa bilangan bulat.',
            'jumlah.min' => 'Jumlah stok masuk minimal 1.',
            'jumlah.max' => 'Jumlah stok masuk melebihi batas maksimum.',
            'tgl_masuk.required' => 'Tanggal masuk wajib diisi.',
            'tgl_masuk.date' => 'Format tanggal masuk tidak valid.',
        ];
    }
}
