<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Pengguna;
use App\Models\StokKeluar;
use App\Models\StokMasuk;
use App\Models\Supplier;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Feature test untuk Fase 4: Dashboard Ringkasan Inventori & Laporan Stok/Transaksi.
 * Menggunakan DatabaseTransactions agar data & trigger MySQL eksisting tetap terjaga.
 */
class PhaseFourTest extends TestCase
{
    use DatabaseTransactions;

    private function buatAdmin(): Pengguna
    {
        return Pengguna::create([
            'username' => 'test_admin_' . uniqid(),
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
    }

    private function buatPimpinan(): Pengguna
    {
        return Pengguna::create([
            'username' => 'test_pimpinan_' . uniqid(),
            'password' => Hash::make('password'),
            'role' => 'pimpinan',
        ]);
    }

    private function buatBarang(array $override = []): Barang
    {
        return Barang::create(array_merge([
            'nama_barang' => 'Barang Test ' . uniqid(),
            'kategori' => 'Kategori Test',
            'stok' => 0,
            'harga' => 25000,
            'satuan' => 'pcs',
        ], $override));
    }

    private function buatSupplier(array $override = []): Supplier
    {
        return Supplier::create(array_merge([
            'nama_supplier' => 'Supplier Test ' . uniqid(),
            'alamat' => 'Jl. Merdeka No. 10',
            'no_hp' => '081234567890',
        ], $override));
    }

    // =========================================================================
    // DASHBOARD RINGKASAN INVENTORI
    // =========================================================================

    #[Test]
    public function admin_melihat_ringkasan_dashboard_dan_aksi_cepat(): void
    {
        $admin = $this->buatAdmin();
        $barangMenipis = $this->buatBarang([
            'nama_barang' => 'Lakban Menipis ' . uniqid(),
            'stok' => 4,
        ]);
        $supplier = $this->buatSupplier();

        StokMasuk::create([
            'id_barang' => $barangMenipis->id_barang,
            'id_supplier' => $supplier->id_supplier,
            'jumlah' => 5,
            'tgl_masuk' => now()->toDateString(),
            'id_user' => $admin->id_user,
        ]);

        // Trigger trg_stok_keluar akan mengurangi stok dari 4 menjadi 2
        StokKeluar::create([
            'id_barang' => $barangMenipis->id_barang,
            'jumlah' => 2,
            'tgl_keluar' => now()->toDateString(),
            'keterangan' => 'Pengambilan uji dashboard',
            'id_user' => $admin->id_user,
        ]);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee('Total Jenis Barang')
            ->assertSee('Stok Menipis')
            ->assertSee('Stok Masuk Bulan Ini')
            ->assertSee('Stok Keluar Bulan Ini')
            ->assertSee($barangMenipis->nama_barang)
            ->assertSee('Catat Stok Masuk')
            ->assertSee('Catat Stok Keluar')
            ->assertSee(route('laporan.index'), false);
    }

    #[Test]
    public function pimpinan_melihat_ringkasan_dashboard_tanpa_aksi_tambah_atau_manajemen_pengguna(): void
    {
        $pimpinan = $this->buatPimpinan();

        $this->actingAs($pimpinan)
            ->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee('Total Jenis Barang')
            ->assertSee('Buka Laporan')
            ->assertDontSee('Catat Stok Masuk')
            ->assertDontSee('Catat Stok Keluar')
            ->assertDontSee('Manajemen Pengguna');
    }

    // =========================================================================
    // LAPORAN STOK & TRANSAKSI
    // =========================================================================

    #[Test]
    public function tamu_diarahkan_ke_login_saat_akses_laporan(): void
    {
        $this->get(route('laporan.index'))->assertRedirect(route('login'));
    }

    #[Test]
    public function admin_dan_pimpinan_bisa_mengakses_halaman_laporan(): void
    {
        $admin = $this->buatAdmin();
        $pimpinan = $this->buatPimpinan();

        $this->actingAs($admin)
            ->get(route('laporan.index'))
            ->assertStatus(200)
            ->assertSee('Laporan Stok &amp; Transaksi', false)
            ->assertSee('Cetak Laporan');

        $this->actingAs($pimpinan)
            ->get(route('laporan.index'))
            ->assertStatus(200)
            ->assertSee('Rekapitulasi Stok Barang Saat Ini')
            ->assertSee('Cetak Laporan');
    }

    #[Test]
    public function filter_laporan_berdasarkan_tanggal_kategori_supplier_dan_jenis_bekerja(): void
    {
        $admin = $this->buatAdmin();
        $kategoriUnik = 'KAT_' . uniqid();
        $barangMasuk = $this->buatBarang([
            'nama_barang' => 'Kertas Laporan ' . uniqid(),
            'kategori' => $kategoriUnik,
            'stok' => 30,
        ]);
        $barangLain = $this->buatBarang([
            'nama_barang' => 'Barang Lain ' . uniqid(),
            'kategori' => 'KAT_LAIN_' . uniqid(),
            'stok' => 15,
        ]);
        $supplierA = $this->buatSupplier(['nama_supplier' => 'Supplier Alpha ' . uniqid()]);
        $supplierB = $this->buatSupplier(['nama_supplier' => 'Supplier Beta ' . uniqid()]);

        StokMasuk::create([
            'id_barang' => $barangMasuk->id_barang,
            'id_supplier' => $supplierA->id_supplier,
            'jumlah' => 12,
            'tgl_masuk' => '2026-11-15',
            'id_user' => $admin->id_user,
        ]);

        StokMasuk::create([
            'id_barang' => $barangLain->id_barang,
            'id_supplier' => $supplierB->id_supplier,
            'jumlah' => 20,
            'tgl_masuk' => '2026-11-25',
            'id_user' => $admin->id_user,
        ]);

        // Filter jenis=masuk, kategoriUnik, supplierA, rentang 2026-11-01..2026-11-20
        $this->actingAs($admin)
            ->get(route('laporan.index', [
                'jenis' => 'masuk',
                'tanggal_mulai' => '2026-11-01',
                'tanggal_selesai' => '2026-11-20',
                'kategori' => $kategoriUnik,
                'id_supplier' => $supplierA->id_supplier,
            ]))
            ->assertStatus(200)
            ->assertSee('Laporan Transaksi Stok Masuk')
            ->assertSee($barangMasuk->nama_barang)
            ->assertDontSee($barangLain->nama_barang)
            ->assertDontSee('Rekapitulasi Stok Barang Saat Ini')
            ->assertDontSee('Laporan Transaksi Stok Keluar');
    }

    #[Test]
    public function validasi_filter_laporan_menolak_rentang_tanggal_tidak_valid_dalam_bahasa_indonesia(): void
    {
        $pimpinan = $this->buatPimpinan();

        $response = $this->actingAs($pimpinan)->get(route('laporan.index', [
            'jenis' => 'tidak_valid',
            'tanggal_mulai' => '2026-11-28',
            'tanggal_selesai' => '2026-11-01',
        ]));

        $response->assertSessionHasErrors([
            'jenis' => 'Jenis laporan tidak valid.',
            'tanggal_selesai' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
        ]);
    }
}
