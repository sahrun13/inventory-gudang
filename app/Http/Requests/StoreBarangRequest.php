<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi permintaan pembuatan data master barang baru.
 */
class StoreBarangRequest extends FormRequest
{
    /**
     * Tentukan apakah pengguna berhak membuat permintaan ini.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Aturan validasi untuk data barang.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'nama_barang' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:50'],
            'harga' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'satuan' => ['required', 'string', 'max:20'],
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
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'nama_barang.max' => 'Nama barang maksimal 100 karakter.',
            'kategori.required' => 'Kategori wajib diisi.',
            'kategori.max' => 'Kategori maksimal 50 karakter.',
            'harga.required' => 'Harga barang wajib diisi.',
            'harga.numeric' => 'Harga barang harus berupa angka.',
            'harga.min' => 'Harga barang tidak boleh kurang dari 0.',
            'harga.max' => 'Harga barang melebihi batas maksimum.',
            'satuan.required' => 'Satuan barang wajib diisi.',
            'satuan.max' => 'Satuan barang maksimal 20 karakter.',
        ];
    }
}
