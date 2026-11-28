<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Pengguna;
use App\Models\Supplier;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Feature test untuk Fase 2: CRUD Barang, Supplier, dan Manajemen Pengguna.
 * Menggunakan DatabaseTransactions agar tidak memerlukan SQLite (pdo_sqlite tidak tersedia).
 */
class PhaseTwoTest extends TestCase
{
    use DatabaseTransactions;

    // -------------------------------------------------------------------------
    // Helper: buat pengguna sementara untuk test
    // -------------------------------------------------------------------------

    private function buatAdmin(): Pengguna
    {
        return Pengguna::create([
            'username' => 'test_admin_' . uniqid(),
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);
    }

    private function buatPimpinan(): Pengguna
    {
        return Pengguna::create([
            'username' => 'test_pimpinan_' . uniqid(),
            'password' => Hash::make('password'),
            'role'     => 'pimpinan',
        ]);
    }

    private function buatBarang(array $override = []): Barang
    {
        return Barang::create(array_merge([
            'nama_barang' => 'Barang Test ' . uniqid(),
            'kategori'    => 'Kategori Test',
            'stok'        => 0,
            'harga'       => 10000,
            'satuan'      => 'pcs',
        ], $override));
    }

    private function buatSupplier(array $override = []): Supplier
    {
        return Supplier::create(array_merge([
            'nama_supplier' => 'Supplier Test ' . uniqid(),
            'alamat'        => 'Jl. Test No. 1',
            'no_hp'         => '08123456789',
        ], $override));
    }

    // =========================================================================
    // MASTER BARANG — Hak Akses
    // =========================================================================

    #[Test]
    public function admin_bisa_akses_halaman_daftar_barang(): void
    {
        $admin = $this->buatAdmin();

        $this->actingAs($admin)
            ->get(route('barang.index'))
            ->assertStatus(200)
            ->assertSee('Barang');
    }

    #[Test]
    public function pimpinan_bisa_akses_halaman_daftar_barang(): void
    {
        $pimpinan = $this->buatPimpinan();

        $this->actingAs($pimpinan)
            ->get(route('barang.index'))
            ->assertStatus(200);
    }

    #[Test]
    public function tamu_tidak_bisa_akses_halaman_daftar_barang(): void
    {
        $this->get(route('barang.index'))
            ->assertRedirect(route('login'));
    }

    #[Test]
    public function admin_bisa_akses_form_tambah_barang(): void
    {
        $admin = $this->buatAdmin();

        $this->actingAs($admin)
            ->get(route('barang.create'))
            ->assertStatus(200);
    }

    #[Test]
    public function pimpinan_tidak_bisa_akses_form_tambah_barang(): void
    {
        $pimpinan = $this->buatPimpinan();

        $this->actingAs($pimpinan)
            ->get(route('barang.create'))
            ->assertStatus(403);
    }

    // =========================================================================
    // MASTER BARANG — Store / Create
    // =========================================================================

    #[Test]
    public function admin_bisa_tambah_barang_baru_dan_stok_awal_adalah_nol(): void
    {
        $admin = $this->buatAdmin();

        $this->actingAs($admin)
            ->post(route('barang.store'), [
                'nama_barang' => 'Barang Baru Test',
                'kategori'    => 'Elektronik',
                'harga'       => 500000,
                'satuan'      => 'unit',
            ])
            ->assertRedirect(route('barang.index'))
            ->assertSessionHas('success');

        $barang = Barang::where('nama_barang', 'Barang Baru Test')->first();
        $this->assertNotNull($barang);
        $this->assertEquals(0, $barang->stok, 'Stok awal barang baru harus 0, bukan nilai dari form.');
    }

    #[Test]
    public function pimpinan_tidak_bisa_tambah_barang_baru(): void
    {
        $pimpinan = $this->buatPimpinan();

        $this->actingAs($pimpinan)
            ->post(route('barang.store'), [
                'nama_barang' => 'Barang Pimpinan',
                'kategori'    => 'Alat',
                'harga'       => 1000,
                'satuan'      => 'pcs',
            ])
            ->assertStatus(403);
    }

    #[Test]
    public function tambah_barang_gagal_jika_nama_barang_kosong(): void
    {
        $admin = $this->buatAdmin();

        $this->actingAs($admin)
            ->post(route('barang.store'), [
                'nama_barang' => '',
                'kategori'    => 'Elektronik',
                'harga'       => 500000,
                'satuan'      => 'unit',
            ])
            ->assertSessionHasErrors('nama_barang');
    }

    #[Test]
    public function tambah_barang_gagal_jika_harga_bukan_angka(): void
    {
        $admin = $this->buatAdmin();

        $this->actingAs($admin)
            ->post(route('barang.store'), [
                'nama_barang' => 'Barang Valid',
                'kategori'    => 'Elektronik',
                'harga'       => 'bukan-angka',
                'satuan'      => 'unit',
            ])
            ->assertSessionHasErrors('harga');
    }

    // =========================================================================
    // MASTER BARANG — Update / Edit
    // =========================================================================

    #[Test]
    public function admin_bisa_edit_data_barang_tanpa_mengubah_stok(): void
    {
        $admin  = $this->buatAdmin();
        $barang = $this->buatBarang(['stok' => 50]);

        $this->actingAs($admin)
            ->put(route('barang.update', $barang), [
                'nama_barang' => 'Nama Barang Diubah',
                'kategori'    => 'Kategori Baru',
                'harga'       => 99000,
                'satuan'      => 'lusin',
            ])
            ->assertRedirect(route('barang.index'))
            ->assertSessionHas('success');

        $barang->refresh();
        $this->assertEquals('Nama Barang Diubah', $barang->nama_barang);
        $this->assertEquals('Kategori Baru', $barang->kategori);
        $this->assertEquals(50, $barang->stok, 'Stok tidak boleh berubah saat edit data barang.');
    }

    #[Test]
    public function pimpinan_tidak_bisa_edit_data_barang(): void
    {
        $pimpinan = $this->buatPimpinan();
        $barang   = $this->buatBarang();

        $this->actingAs($pimpinan)
            ->put(route('barang.update', $barang), [
                'nama_barang' => 'Diubah Pimpinan',
                'kategori'    => 'Alat',
                'harga'       => 1000,
                'satuan'      => 'pcs',
            ])
            ->assertStatus(403);
    }

    // =========================================================================
    // MASTER BARANG — Destroy / Delete
    // =========================================================================

    #[Test]
    public function admin_bisa_hapus_barang_yang_tidak_punya_transaksi(): void
    {
        $admin  = $this->buatAdmin();
        $barang = $this->buatBarang();

        $this->actingAs($admin)
            ->delete(route('barang.destroy', $barang))
            ->assertRedirect(route('barang.index'))
            ->assertSessionHas('success');

        $this->assertNull(Barang::find($barang->id_barang));
    }

    #[Test]
    public function pimpinan_tidak_bisa_hapus_barang(): void
    {
        $pimpinan = $this->buatPimpinan();
        $barang   = $this->buatBarang();

        $this->actingAs($pimpinan)
            ->delete(route('barang.destroy', $barang))
            ->assertStatus(403);
    }

    // =========================================================================
    // MASTER SUPPLIER — Hak Akses
    // =========================================================================

    #[Test]
    public function admin_bisa_akses_halaman_daftar_supplier(): void
    {
        $admin = $this->buatAdmin();

        $this->actingAs($admin)
            ->get(route('supplier.index'))
            ->assertStatus(200);
    }

    #[Test]
    public function pimpinan_bisa_akses_halaman_daftar_supplier(): void
    {
        $pimpinan = $this->buatPimpinan();

        $this->actingAs($pimpinan)
            ->get(route('supplier.index'))
            ->assertStatus(200);
    }

    #[Test]
    public function pimpinan_tidak_bisa_akses_form_tambah_supplier(): void
    {
        $pimpinan = $this->buatPimpinan();

        $this->actingAs($pimpinan)
            ->get(route('supplier.create'))
            ->assertStatus(403);
    }

    // =========================================================================
    // MASTER SUPPLIER — Store / Create
    // =========================================================================

    #[Test]
    public function admin_bisa_tambah_supplier_baru(): void
    {
        $admin = $this->buatAdmin();

        $this->actingAs($admin)
            ->post(route('supplier.store'), [
                'nama_supplier' => 'PT. Test Jaya',
                'alamat'        => 'Jl. Merdeka No. 10',
                'no_hp'         => '08199999999',
            ])
            ->assertRedirect(route('supplier.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('supplier', ['nama_supplier' => 'PT. Test Jaya']);
    }

    #[Test]
    public function tambah_supplier_gagal_jika_nama_supplier_kosong(): void
    {
        $admin = $this->buatAdmin();

        $this->actingAs($admin)
            ->post(route('supplier.store'), [
                'nama_supplier' => '',
                'alamat'        => 'Jl. Test',
                'no_hp'         => '08111',
            ])
            ->assertSessionHasErrors('nama_supplier');
    }

    // =========================================================================
    // MASTER SUPPLIER — Update / Edit
    // =========================================================================

    #[Test]
    public function admin_bisa_edit_data_supplier(): void
    {
        $admin    = $this->buatAdmin();
        $supplier = $this->buatSupplier();

        $this->actingAs($admin)
            ->put(route('supplier.update', $supplier), [
                'nama_supplier' => 'Nama Supplier Diubah',
                'alamat'        => 'Jl. Baru No. 99',
                'no_hp'         => '0812000000',
            ])
            ->assertRedirect(route('supplier.index'))
            ->assertSessionHas('success');

        $supplier->refresh();
        $this->assertEquals('Nama Supplier Diubah', $supplier->nama_supplier);
    }

    #[Test]
    public function pimpinan_tidak_bisa_edit_data_supplier(): void
    {
        $pimpinan = $this->buatPimpinan();
        $supplier = $this->buatSupplier();

        $this->actingAs($pimpinan)
            ->put(route('supplier.update', $supplier), [
                'nama_supplier' => 'Diubah Pimpinan',
            ])
            ->assertStatus(403);
    }

    // =========================================================================
    // MASTER SUPPLIER — Destroy / Delete
    // =========================================================================

    #[Test]
    public function admin_bisa_hapus_supplier_yang_tidak_punya_transaksi(): void
    {
        $admin    = $this->buatAdmin();
        $supplier = $this->buatSupplier();

        $this->actingAs($admin)
            ->delete(route('supplier.destroy', $supplier))
            ->assertRedirect(route('supplier.index'))
            ->assertSessionHas('success');

        $this->assertNull(Supplier::find($supplier->id_supplier));
    }

    #[Test]
    public function pimpinan_tidak_bisa_hapus_supplier(): void
    {
        $pimpinan = $this->buatPimpinan();
        $supplier = $this->buatSupplier();

        $this->actingAs($pimpinan)
            ->delete(route('supplier.destroy', $supplier))
            ->assertStatus(403);
    }

    // =========================================================================
    // MANAJEMEN PENGGUNA — Hak Akses
    // =========================================================================

    #[Test]
    public function admin_bisa_akses_halaman_daftar_pengguna(): void
    {
        $admin = $this->buatAdmin();

        $this->actingAs($admin)
            ->get(route('pengguna.index'))
            ->assertStatus(200);
    }

    #[Test]
    public function pimpinan_tidak_bisa_akses_halaman_daftar_pengguna(): void
    {
        $pimpinan = $this->buatPimpinan();

        $this->actingAs($pimpinan)
            ->get(route('pengguna.index'))
            ->assertStatus(403);
    }

    #[Test]
    public function tamu_tidak_bisa_akses_halaman_daftar_pengguna(): void
    {
        $this->get(route('pengguna.index'))
            ->assertRedirect(route('login'));
    }

    // =========================================================================
    // MANAJEMEN PENGGUNA — Store / Create
    // =========================================================================

    #[Test]
    public function admin_bisa_tambah_pengguna_baru_dengan_password_bcrypt(): void
    {
        $admin    = $this->buatAdmin();
        $username = 'pengguna_baru_' . uniqid();

        $this->actingAs($admin)
            ->post(route('pengguna.store'), [
                'username'              => $username,
                'password'              => 'rahasia123',
                'password_confirmation' => 'rahasia123',
                'role'                  => 'pimpinan',
            ])
            ->assertRedirect(route('pengguna.index'))
            ->assertSessionHas('success');

        $pengguna = Pengguna::where('username', $username)->first();
        $this->assertNotNull($pengguna);
        $this->assertTrue(Hash::check('rahasia123', $pengguna->password), 'Password harus ter-hash menggunakan Bcrypt.');
    }

    #[Test]
    public function tambah_pengguna_gagal_jika_username_sudah_ada(): void
    {
        $admin    = $this->buatAdmin();
        $pengguna = $this->buatPimpinan();

        $this->actingAs($admin)
            ->post(route('pengguna.store'), [
                'username'              => $pengguna->username,
                'password'              => 'rahasia123',
                'password_confirmation' => 'rahasia123',
                'role'                  => 'pimpinan',
            ])
            ->assertSessionHasErrors('username');
    }

    #[Test]
    public function tambah_pengguna_gagal_jika_konfirmasi_password_tidak_cocok(): void
    {
        $admin = $this->buatAdmin();

        $this->actingAs($admin)
            ->post(route('pengguna.store'), [
                'username'              => 'user_test_baru_' . uniqid(),
                'password'              => 'rahasia123',
                'password_confirmation' => 'salah456',
                'role'                  => 'admin',
            ])
            ->assertSessionHasErrors('password');
    }

    #[Test]
    public function tambah_pengguna_gagal_jika_role_tidak_valid(): void
    {
        $admin = $this->buatAdmin();

        $this->actingAs($admin)
            ->post(route('pengguna.store'), [
                'username'              => 'user_role_salah_' . uniqid(),
                'password'              => 'rahasia123',
                'password_confirmation' => 'rahasia123',
                'role'                  => 'superadmin',
            ])
            ->assertSessionHasErrors('role');
    }

    // =========================================================================
    // MANAJEMEN PENGGUNA — Update / Edit
    // =========================================================================

    #[Test]
    public function admin_bisa_edit_pengguna_tanpa_mengubah_password_jika_field_kosong(): void
    {
        $admin       = $this->buatAdmin();
        $target      = $this->buatPimpinan();
        $passwordLama = $target->password;

        $this->actingAs($admin)
            ->put(route('pengguna.update', $target), [
                'username' => $target->username,
                'password' => '',
                'role'     => 'admin',
            ])
            ->assertRedirect(route('pengguna.index'))
            ->assertSessionHas('success');

        $target->refresh();
        $this->assertEquals('admin', $target->role, 'Role harus berubah menjadi admin.');
        $this->assertEquals($passwordLama, $target->password, 'Password tidak boleh berubah jika field password dikosongkan.');
    }

    #[Test]
    public function admin_bisa_edit_pengguna_dengan_password_baru_yang_di_hash(): void
    {
        $admin  = $this->buatAdmin();
        $target = $this->buatPimpinan();

        $this->actingAs($admin)
            ->put(route('pengguna.update', $target), [
                'username'              => $target->username,
                'password'              => 'passwordbaru123',
                'password_confirmation' => 'passwordbaru123',
                'role'                  => 'pimpinan',
            ])
            ->assertRedirect(route('pengguna.index'))
            ->assertSessionHas('success');

        $target->refresh();
        $this->assertTrue(Hash::check('passwordbaru123', $target->password), 'Password baru harus ter-hash Bcrypt.');
    }

    // =========================================================================
    // MANAJEMEN PENGGUNA — Destroy / Delete
    // =========================================================================

    #[Test]
    public function admin_bisa_hapus_pengguna_lain_yang_tidak_punya_transaksi(): void
    {
        $admin  = $this->buatAdmin();
        $target = $this->buatPimpinan();

        $this->actingAs($admin)
            ->delete(route('pengguna.destroy', $target))
            ->assertRedirect(route('pengguna.index'))
            ->assertSessionHas('success');

        $this->assertNull(Pengguna::find($target->id_user));
    }

    #[Test]
    public function admin_tidak_bisa_hapus_akun_dirinya_sendiri(): void
    {
        $admin = $this->buatAdmin();

        $this->actingAs($admin)
            ->delete(route('pengguna.destroy', $admin))
            ->assertRedirect(route('pengguna.index'))
            ->assertSessionHas('error');

        $this->assertNotNull(Pengguna::find($admin->id_user), 'Akun sendiri tidak boleh terhapus.');
    }

    #[Test]
    public function pimpinan_tidak_bisa_hapus_pengguna(): void
    {
        $pimpinan = $this->buatPimpinan();
        $target   = $this->buatAdmin();

        $this->actingAs($pimpinan)
            ->delete(route('pengguna.destroy', $target))
            ->assertStatus(403);
    }

    // =========================================================================
    // PENCARIAN / FILTER
    // =========================================================================

    #[Test]
    public function daftar_barang_bisa_dicari_berdasarkan_nama(): void
    {
        $admin = $this->buatAdmin();
        $this->buatBarang(['nama_barang' => 'Keyboard Mekanikal XYZ Test']);
        $this->buatBarang(['nama_barang' => 'Mouse Wireless ABC Test']);

        $this->actingAs($admin)
            ->get(route('barang.index', ['search' => 'Keyboard Mekanikal XYZ Test']))
            ->assertStatus(200)
            ->assertSee('Keyboard Mekanikal XYZ Test')
            ->assertDontSee('Mouse Wireless ABC Test');
    }

    #[Test]
    public function daftar_supplier_bisa_dicari_berdasarkan_nama(): void
    {
        $admin = $this->buatAdmin();
        $this->buatSupplier(['nama_supplier' => 'PT. Maju Jaya Sejahtera Test']);
        $this->buatSupplier(['nama_supplier' => 'CV. Berkah Abadi Test']);

        $this->actingAs($admin)
            ->get(route('supplier.index', ['search' => 'PT. Maju Jaya Sejahtera Test']))
            ->assertStatus(200)
            ->assertSee('PT. Maju Jaya Sejahtera Test')
            ->assertDontSee('CV. Berkah Abadi Test');
    }
}
