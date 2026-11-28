<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Seeder utama aplikasi.
 */
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Jalankan seluruh seeder aplikasi.
     */
    public function run(): void
    {
        $this->call([
            PenggunaSeeder::class,
        ]);
    }
}
