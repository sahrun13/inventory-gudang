<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi permintaan pembuatan data master supplier baru.
 */
class StoreSupplierRequest extends FormRequest
{
    /**
     * Tentukan apakah pengguna berhak membuat permintaan ini.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Aturan validasi untuk data supplier.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'nama_supplier' => ['required', 'string', 'max:100'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:15'],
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
            'nama_supplier.required' => 'Nama supplier wajib diisi.',
            'nama_supplier.max' => 'Nama supplier maksimal 100 karakter.',
            'alamat.max' => 'Alamat supplier maksimal 255 karakter.',
            'no_hp.max' => 'Nomor HP supplier maksimal 15 karakter.',
        ];
    }
}
