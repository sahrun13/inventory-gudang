<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder akun awal untuk admin dan pimpinan.
 */
class PenggunaSeeder extends Seeder
{
    /**
     * Jalankan seeder database.
     */
    public function run(): void
    {
        $akunAwal = [
            ['username' => 'admin', 'role' => 'admin'],
            ['username' => 'pimpinan', 'role' => 'pimpinan'],
        ];

        foreach ($akunAwal as $data) {
            $pengguna = Pengguna::firstOrCreate(
                ['username' => $data['username']],
                [
                    'password' => Hash::make('password'),
                    'role' => $data['role'],
                ]
            );

            // Perbarui password hanya jika data lama belum memakai hash Bcrypt (mis. plaintext bawaan DB).
            $infoHash = password_get_info($pengguna->password);
            if (($infoHash['algoName'] ?? null) !== 'bcrypt') {
                $pengguna->password = Hash::make('password');
                $pengguna->save();
            }
        }
    }
}
