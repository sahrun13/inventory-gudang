<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi permintaan pencatatan transaksi stok keluar baru.
 */
class StoreStokKeluarRequest extends FormRequest
{
    /**
     * Tentukan apakah pengguna berhak membuat permintaan ini.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Aturan validasi untuk transaksi stok keluar.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'id_barang' => ['required', 'integer', 'exists:barang,id_barang'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'tgl_keluar' => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:100'],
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
            'jumlah.required' => 'Jumlah stok keluar wajib diisi.',
            'jumlah.integer' => 'Jumlah stok keluar harus berupa bilangan bulat.',
            'jumlah.min' => 'Jumlah stok keluar minimal 1.',
            'jumlah.max' => 'Jumlah stok keluar melebihi batas maksimum.',
            'tgl_keluar.required' => 'Tanggal keluar wajib diisi.',
            'tgl_keluar.date' => 'Format tanggal keluar tidak valid.',
            'keterangan.max' => 'Keterangan maksimal 100 karakter.',
        ];
    }
}
