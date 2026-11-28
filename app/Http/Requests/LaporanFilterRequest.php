<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi parameter filter halaman laporan stok dan transaksi.
 */
class LaporanFilterRequest extends FormRequest
{
    /**
     * Tentukan apakah pengguna berhak mengakses filter laporan (admin atau pimpinan).
     */
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && ($user->isAdmin() || $user->isPimpinan());
    }

    /**
     * Aturan validasi filter laporan.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'jenis' => ['nullable', 'in:semua,stok,masuk,keluar'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'kategori' => ['nullable', 'string', 'max:50'],
            'id_supplier' => ['nullable', 'integer', 'exists:supplier,id_supplier'],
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
            'jenis.in' => 'Jenis laporan tidak valid.',
            'tanggal_mulai.date' => 'Format tanggal mulai tidak valid.',
            'tanggal_selesai.date' => 'Format tanggal selesai tidak valid.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
            'kategori.max' => 'Kategori maksimal 50 karakter.',
            'id_supplier.integer' => 'Supplier tidak valid.',
            'id_supplier.exists' => 'Supplier yang dipilih tidak ditemukan.',
        ];
    }
}
