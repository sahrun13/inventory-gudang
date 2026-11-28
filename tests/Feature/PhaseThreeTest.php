<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Pengguna;
use App\Models\StokKeluar;
use App\Models\StokMasuk;
use App\Models\Supplier;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Feature test untuk Fase 3: Transaksi Stok Masuk & Stok Keluar.
 * Menggunakan DatabaseTransactions agar data & trigger MySQL eksisting tetap terjaga.
 */
class PhaseThreeTest extends TestCase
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
            'harga' => 15000,
            'satuan' => 'pcs',
        ], $override));
    }

    private function buatSupplier(array $override = []): Supplier
    {
        return Supplier::create(array_merge([
            'nama_supplier' => 'Supplier Test ' . uniqid(),
            'alamat' => 'Jl. Gudang No. 1',
            'no_hp' => '081234567890',
        ], $override));
    }

    // =========================================================================
    // AUTENTIKASI & NAVIGASI SIDEBAR
    // =========================================================================

    #[Test]
    public function tamu_diarahkan_ke_login_saat_akses_stok_masuk_dan_stok_keluar(): void
    {
        $this->get(route('stok-masuk.index'))->assertRedirect(route('login'));
        $this->get(route('stok-keluar.index'))->assertRedirect(route('login'));
    }

    #[Test]
    public function sidebar_menampilkan_tautan_stok_masuk_dan_stok_keluar(): void
    {
        $admin = $this->buatAdmin();

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee(route('stok-masuk.index'), false)
            ->assertSee(route('stok-keluar.index'), false);
    }

    // =========================================================================
    // TRANSAKSI STOK MASUK
    // =========================================================================

    #[Test]
    public function admin_dan_pimpinan_bisa_melihat_riwayat_stok_masuk(): void
    {
        $admin = $this->buatAdmin();
        $pimpinan = $this->buatPimpinan();

        $this->actingAs($admin)
            ->get(route('stok-masuk.index'))
            ->assertStatus(200)
            ->assertSee('Catat Stok Masuk');

        $this->actingAs($pimpinan)
            ->get(route('stok-masuk.index'))
            ->assertStatus(200)
            ->assertDontSee('Catat Stok Masuk');
    }

    #[Test]
    public function admin_bisa_catat_stok_masuk_dan_stok_barang_bertambah_otomatis(): void
    {
        $admin = $this->buatAdmin();
        $barang = $this->buatBarang(['stok' => 10]);
        $supplier = $this->buatSupplier();

        $response = $this->actingAs($admin)->post(route('stok-masuk.store'), [
            'id_barang' => $barang->id_barang,
            'id_supplier' => $supplier->id_supplier,
            'jumlah' => 25,
            'tgl_masuk' => '2026-11-28',
        ]);

        $response->assertRedirect(route('stok-masuk.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('stok_masuk', [
            'id_barang' => $barang->id_barang,
            'id_supplier' => $supplier->id_supplier,
            'jumlah' => 25,
            'tgl_masuk' => '2026-11-28',
            'id_user' => $admin->id_user,
        ]);

        $this->assertSame(35, $barang->fresh()->stok);
    }

    #[Test]
    public function validasi_stok_masuk_mengembalikan_pesan_bahasa_indonesia(): void
    {
        $admin = $this->buatAdmin();

        $response = $this->actingAs($admin)->post(route('stok-masuk.store'), [
            'id_barang' => '',
            'id_supplier' => '',
            'jumlah' => 0,
            'tgl_masuk' => '',
        ]);

        $response->assertSessionHasErrors([
            'id_barang' => 'Barang wajib dipilih.',
            'id_supplier' => 'Supplier wajib dipilih.',
            'jumlah' => 'Jumlah stok masuk minimal 1.',
            'tgl_masuk' => 'Tanggal masuk wajib diisi.',
        ]);
    }

    #[Test]
    public function filter_pencarian_dan_tanggal_stok_masuk_bekerja(): void
    {
        $admin = $this->buatAdmin();
        $barangA = $this->buatBarang(['nama_barang' => 'Kertas A4 Unik ' . uniqid()]);
        $barangB = $this->buatBarang(['nama_barang' => 'Tinta Printer Unik ' . uniqid()]);
        $supplier = $this->buatSupplier();

        StokMasuk::create([
            'id_barang' => $barangA->id_barang,
            'id_supplier' => $supplier->id_supplier,
            'jumlah' => 5,
            'tgl_masuk' => '2026-11-10',
            'id_user' => $admin->id_user,
        ]);

        StokMasuk::create([
            'id_barang' => $barangB->id_barang,
            'id_supplier' => $supplier->id_supplier,
            'jumlah' => 8,
            'tgl_masuk' => '2026-11-20',
            'id_user' => $admin->id_user,
        ]);

        $this->actingAs($admin)
            ->get(route('stok-masuk.index', [
                'search' => $barangA->nama_barang,
                'tanggal_mulai' => '2026-11-01',
                'tanggal_selesai' => '2026-11-15',
            ]))
            ->assertStatus(200)
            ->assertSee($barangA->nama_barang)
            ->assertDontSee($barangB->nama_barang);
    }

    #[Test]
    public function admin_bisa_hapus_stok_masuk_jika_stok_barang_mencukupi(): void
    {
        $admin = $this->buatAdmin();
        $barang = $this->buatBarang(['stok' => 30]);
        $supplier = $this->buatSupplier();

        $stokMasuk = StokMasuk::create([
            'id_barang' => $barang->id_barang,
            'id_supplier' => $supplier->id_supplier,
            'jumlah' => 20,
            'tgl_masuk' => '2026-11-28',
            'id_user' => $admin->id_user,
        ]);

        $response = $this->actingAs($admin)
            ->delete(route('stok-masuk.destroy', $stokMasuk));

        $response->assertRedirect(route('stok-masuk.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('stok_masuk', ['id_masuk' => $stokMasuk->id_masuk]);
        $this->assertSame(10, $barang->fresh()->stok);
    }

    #[Test]
    public function hapus_stok_masuk_ditolak_jika_stok_barang_saat_ini_kurang_dari_jumlah_masuk(): void
    {
        $admin = $this->buatAdmin();
        $barang = $this->buatBarang(['stok' => 5]);
        $supplier = $this->buatSupplier();

        $stokMasuk = StokMasuk::create([
            'id_barang' => $barang->id_barang,
            'id_supplier' => $supplier->id_supplier,
            'jumlah' => 20,
            'tgl_masuk' => '2026-11-28',
            'id_user' => $admin->id_user,
        ]);

        $response = $this->actingAs($admin)
            ->delete(route('stok-masuk.destroy', $stokMasuk));

        $response->assertRedirect(route('stok-masuk.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('stok_masuk', ['id_masuk' => $stokMasuk->id_masuk]);
        $this->assertSame(5, $barang->fresh()->stok);
    }

    #[Test]
    public function pimpinan_tidak_bisa_tambah_atau_hapus_stok_masuk(): void
    {
        $pimpinan = $this->buatPimpinan();
        $admin = $this->buatAdmin();
        $barang = $this->buatBarang(['stok' => 20]);
        $supplier = $this->buatSupplier();

        $stokMasuk = StokMasuk::create([
            'id_barang' => $barang->id_barang,
            'id_supplier' => $supplier->id_supplier,
            'jumlah' => 10,
            'tgl_masuk' => '2026-11-28',
            'id_user' => $admin->id_user,
        ]);

        $this->actingAs($pimpinan)->get(route('stok-masuk.create'))->assertStatus(403);
        $this->actingAs($pimpinan)->post(route('stok-masuk.store'), [
            'id_barang' => $barang->id_barang,
            'id_supplier' => $supplier->id_supplier,
            'jumlah' => 5,
            'tgl_masuk' => '2026-11-28',
        ])->assertStatus(403);
        $this->actingAs($pimpinan)->delete(route('stok-masuk.destroy', $stokMasuk))->assertStatus(403);
    }

    // =========================================================================
    // TRANSAKSI STOK KELUAR & TRIGGER MYSQL
    // =========================================================================

    #[Test]
    public function admin_dan_pimpinan_bisa_melihat_riwayat_stok_keluar(): void
    {
        $admin = $this->buatAdmin();
        $pimpinan = $this->buatPimpinan();

        $this->actingAs($admin)
            ->get(route('stok-keluar.index'))
            ->assertStatus(200)
            ->assertSee('Catat Stok Keluar');

        $this->actingAs($pimpinan)
            ->get(route('stok-keluar.index'))
            ->assertStatus(200)
            ->assertDontSee('Catat Stok Keluar');
    }

    #[Test]
    public function admin_bisa_catat_stok_keluar_dan_trigger_mysql_mengurangi_stok_tanpa_pengurangan_ganda(): void
    {
        $admin = $this->buatAdmin();
        $barang = $this->buatBarang(['stok' => 50]);

        $response = $this->actingAs($admin)->post(route('stok-keluar.store'), [
            'id_barang' => $barang->id_barang,
            'jumlah' => 15,
            'tgl_keluar' => '2026-11-28',
            'keterangan' => 'Pengiriman cabang utama',
        ]);

        $response->assertRedirect(route('stok-keluar.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('stok_keluar', [
            'id_barang' => $barang->id_barang,
            'jumlah' => 15,
            'tgl_keluar' => '2026-11-28',
            'keterangan' => 'Pengiriman cabang utama',
            'id_user' => $admin->id_user,
        ]);

        // Pastikan berkurang tepat 15 oleh trigger trg_stok_keluar (bukan 30)
        $this->assertSame(35, $barang->fresh()->stok);
    }

    #[Test]
    public function catat_stok_keluar_ditolak_jika_stok_tidak_mencukupi(): void
    {
        $admin = $this->buatAdmin();
        $barang = $this->buatBarang(['stok' => 5]);

        $response = $this->actingAs($admin)->post(route('stok-keluar.store'), [
            'id_barang' => $barang->id_barang,
            'jumlah' => 10,
            'tgl_keluar' => '2026-11-28',
            'keterangan' => 'Melebihi stok',
        ]);

        $response->assertRedirect()
            ->assertSessionHasErrors('jumlah')
            ->assertSessionHas('error');

        $this->assertDatabaseMissing('stok_keluar', [
            'id_barang' => $barang->id_barang,
            'jumlah' => 10,
        ]);
        $this->assertSame(5, $barang->fresh()->stok);
    }

    #[Test]
    public function trigger_mysql_trg_cek_stok_keluar_aktif_menolak_insert_stok_kurang(): void
    {
        $admin = $this->buatAdmin();
        $barang = $this->buatBarang(['stok' => 3]);

        $this->expectException(QueryException::class);

        try {
            StokKeluar::create([
                'id_barang' => $barang->id_barang,
                'jumlah' => 10,
                'tgl_keluar' => '2026-11-28',
                'keterangan' => 'Uji trigger langsung',
                'id_user' => $admin->id_user,
            ]);
        } catch (QueryException $e) {
            $this->assertSame('45000', $e->errorInfo[0] ?? $e->getCode());
            throw $e;
        }
    }

    #[Test]
    public function validasi_stok_keluar_mengembalikan_pesan_bahasa_indonesia(): void
    {
        $admin = $this->buatAdmin();

        $response = $this->actingAs($admin)->post(route('stok-keluar.store'), [
            'id_barang' => '',
            'jumlah' => 0,
            'tgl_keluar' => '',
            'keterangan' => str_repeat('a', 101),
        ]);

        $response->assertSessionHasErrors([
            'id_barang' => 'Barang wajib dipilih.',
            'jumlah' => 'Jumlah stok keluar minimal 1.',
            'tgl_keluar' => 'Tanggal keluar wajib diisi.',
            'keterangan' => 'Keterangan maksimal 100 karakter.',
        ]);
    }

    #[Test]
    public function admin_bisa_hapus_stok_keluar_dan_mengembalikan_stok_barang(): void
    {
        $admin = $this->buatAdmin();
        $barang = $this->buatBarang(['stok' => 25]);

        // Insert memicu trigger trg_stok_keluar sehingga stok menjadi 25 - 10 = 15
        $stokKeluar = StokKeluar::create([
            'id_barang' => $barang->id_barang,
            'jumlah' => 10,
            'tgl_keluar' => '2026-11-28',
            'keterangan' => 'Akan dihapus',
            'id_user' => $admin->id_user,
        ]);

        $this->assertSame(15, $barang->fresh()->stok);

        $response = $this->actingAs($admin)
            ->delete(route('stok-keluar.destroy', $stokKeluar));

        $response->assertRedirect(route('stok-keluar.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('stok_keluar', ['id_keluar' => $stokKeluar->id_keluar]);
        $this->assertSame(25, $barang->fresh()->stok);
    }

    #[Test]
    public function pimpinan_tidak_bisa_tambah_atau_hapus_stok_keluar(): void
    {
        $pimpinan = $this->buatPimpinan();
        $admin = $this->buatAdmin();
        $barang = $this->buatBarang(['stok' => 20]);

        $stokKeluar = StokKeluar::create([
            'id_barang' => $barang->id_barang,
            'jumlah' => 5,
            'tgl_keluar' => '2026-11-28',
            'keterangan' => 'Test RBAC',
            'id_user' => $admin->id_user,
        ]);

        $this->actingAs($pimpinan)->get(route('stok-keluar.create'))->assertStatus(403);
        $this->actingAs($pimpinan)->post(route('stok-keluar.store'), [
            'id_barang' => $barang->id_barang,
            'jumlah' => 5,
            'tgl_keluar' => '2026-11-28',
        ])->assertStatus(403);
        $this->actingAs($pimpinan)->delete(route('stok-keluar.destroy', $stokKeluar))->assertStatus(403);
    }
}
