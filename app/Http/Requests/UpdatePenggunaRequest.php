<?php

namespace App\Http\Requests;

use App\Models\Pengguna;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi permintaan pembaruan akun pengguna.
 */
class UpdatePenggunaRequest extends FormRequest
{
    /**
     * Tentukan apakah pengguna berhak membuat permintaan ini.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Aturan validasi untuk pembaruan pengguna.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        /** @var Pengguna $pengguna */
        $pengguna = $this->route('pengguna');

        return [
            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('pengguna', 'username')->ignore($pengguna->id_user, 'id_user'),
            ],
            'password' => ['nullable', 'string', 'min:6', 'max:255', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'pimpinan'])],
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
            'username.required' => 'Username wajib diisi.',
            'username.max' => 'Username maksimal 50 karakter.',
            'username.unique' => 'Username sudah digunakan oleh akun lain.',
            'password.min' => 'Kata sandi baru minimal 6 karakter.',
            'password.max' => 'Kata sandi baru maksimal 255 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'role.required' => 'Role pengguna wajib dipilih.',
            'role.in' => 'Role pengguna harus admin atau pimpinan.',
        ];
    }
}
