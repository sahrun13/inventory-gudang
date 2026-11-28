<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Pengguna;
use App\Models\StokKeluar;
use App\Models\StokMasuk;
use App\Models\Supplier;
use Database\Seeders\PenggunaSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class PhaseOneTest extends TestCase
{
    use DatabaseTransactions;

    public function test_models_follow_contract_configuration_and_relations(): void
    {
        $this->seed(PenggunaSeeder::class);

        $admin = Pengguna::where('username', 'admin')->firstOrFail();
        $this->assertSame('pengguna', $admin->getTable());
        $this->assertSame('id_user', $admin->getKeyName());
        $this->assertFalse($admin->timestamps);
        $this->assertNull($admin->getRememberTokenName());

        $barang = Barang::create([
            'nama_barang' => 'Barang Uji Fase 1',
            'kategori' => 'ATK',
            'stok' => 10,
            'harga' => 45000,
            'satuan' => 'rim',
        ]);
        $this->assertSame('barang', $barang->getTable());
        $this->assertSame('id_barang', $barang->getKeyName());
        $this->assertFalse($barang->timestamps);

        $supplier = Supplier::create([
            'nama_supplier' => 'Supplier Uji Fase 1',
            'alamat' => 'Jl. Merdeka No. 1',
            'no_hp' => '081234567890',
        ]);
        $this->assertSame('supplier', $supplier->getTable());
        $this->assertSame('id_supplier', $supplier->getKeyName());
        $this->assertFalse($supplier->timestamps);

        $masuk = StokMasuk::create([
            'id_barang' => $barang->id_barang,
            'id_supplier' => $supplier->id_supplier,
            'jumlah' => 5,
            'tgl_masuk' => '2026-11-28',
            'id_user' => $admin->id_user,
        ]);
        $this->assertSame('stok_masuk', $masuk->getTable());
        $this->assertSame('id_masuk', $masuk->getKeyName());
        $this->assertFalse($masuk->timestamps);

        $keluar = StokKeluar::create([
            'id_barang' => $barang->id_barang,
            'jumlah' => 2,
            'tgl_keluar' => '2026-11-28',
            'keterangan' => 'Pengujian relasi Fase 1',
            'id_user' => $admin->id_user,
        ]);
        $this->assertSame('stok_keluar', $keluar->getTable());
        $this->assertSame('id_keluar', $keluar->getKeyName());
        $this->assertFalse($keluar->timestamps);

        $this->assertTrue($masuk->barang->is($barang));
        $this->assertTrue($masuk->supplier->is($supplier));
        $this->assertTrue($masuk->pengguna->is($admin));

        $this->assertTrue($keluar->barang->is($barang));
        $this->assertTrue($keluar->pengguna->is($admin));

        $this->assertTrue($barang->stokMasuk->contains($masuk));
        $this->assertTrue($barang->stokKeluar->contains($keluar));
        $this->assertTrue($supplier->stokMasuk->contains($masuk));
        $this->assertTrue($admin->stokMasuk->contains($masuk));
        $this->assertTrue($admin->stokKeluar->contains($keluar));
    }

    public function test_pengguna_seeder_is_idempotent(): void
    {
        $this->seed(PenggunaSeeder::class);
        $countAfterFirstSeed = Pengguna::count();

        $this->seed(PenggunaSeeder::class);
        $this->assertSame($countAfterFirstSeed, Pengguna::count());

        $this->assertDatabaseHas('pengguna', ['username' => 'admin', 'role' => 'admin']);
        $this->assertDatabaseHas('pengguna', ['username' => 'pimpinan', 'role' => 'pimpinan']);
    }

    public function test_guest_is_redirected_from_dashboard_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_login_page_renders_in_indonesian(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('Inventory Gudang');
        $response->assertSee('Username');
        $response->assertSee('Kata Sandi');
        $response->assertSee('Masuk');
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        $this->seed(PenggunaSeeder::class);

        $response = $this->from(route('login'))->post(route('login.attempt'), [
            'username' => 'admin',
            'password' => 'salah',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_admin_can_login_see_admin_sidebar_and_logout(): void
    {
        $this->seed(PenggunaSeeder::class);

        $loginResponse = $this->post(route('login.attempt'), [
            'username' => 'admin',
            'password' => 'password',
        ]);

        $loginResponse->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $dashboardResponse = $this->get(route('dashboard'));
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Manajemen Pengguna');
        $dashboardResponse->assertSee('Keluar');

        $logoutResponse = $this->post(route('logout'));
        $logoutResponse->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_pimpinan_can_login_and_sidebar_hides_user_management(): void
    {
        $this->seed(PenggunaSeeder::class);

        $this->post(route('login.attempt'), [
            'username' => 'pimpinan',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $dashboardResponse = $this->get(route('dashboard'));
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Pimpinan');
        $dashboardResponse->assertDontSee('Manajemen Pengguna');
    }

    public function test_role_middleware_enforces_admin_and_pimpinan_access(): void
    {
        $this->seed(PenggunaSeeder::class);

        Route::middleware(['web', 'auth', 'role:admin'])->get('/_test-admin', fn () => 'ok-admin');
        Route::middleware(['web', 'auth', 'role:pimpinan'])->get('/_test-pimpinan', fn () => 'ok-pimpinan');

        $admin = Pengguna::where('username', 'admin')->firstOrFail();
        $pimpinan = Pengguna::where('username', 'pimpinan')->firstOrFail();

        $this->actingAs($admin)->get('/_test-admin')->assertOk();
        $this->actingAs($admin)->get('/_test-pimpinan')->assertForbidden();

        $this->actingAs($pimpinan)->get('/_test-pimpinan')->assertOk();
        $this->actingAs($pimpinan)->get('/_test-admin')->assertForbidden();
    }
}
