<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\StokKeluar;
use App\Models\StokMasuk;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller halaman dashboard utama setelah pengguna login.
 */
class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard beserta ringkasan statistik inventori dan aktivitas terbaru.
     */
    public function __invoke(Request $request): View
    {
        $awalBulan = now()->startOfMonth()->toDateString();
        $akhirBulan = now()->endOfMonth()->toDateString();

        $stokMasukBulanIni = StokMasuk::query()
            ->whereBetween('tgl_masuk', [$awalBulan, $akhirBulan]);

        $stokKeluarBulanIni = StokKeluar::query()
            ->whereBetween('tgl_keluar', [$awalBulan, $akhirBulan]);

        return view('dashboard', [
            'pengguna' => $request->user(),
            'totalBarang' => Barang::query()->count(),
            'totalStok' => (int) Barang::query()->sum('stok'),
            'barangStokMenipisCount' => Barang::query()->where('stok', '<=', 10)->count(),
            'barangStokHabisCount' => Barang::query()->where('stok', '<=', 0)->count(),
            'totalSupplier' => Supplier::query()->count(),
            'totalStokMasukBulanIni' => (int) (clone $stokMasukBulanIni)->sum('jumlah'),
            'transaksiMasukBulanIni' => (clone $stokMasukBulanIni)->count(),
            'totalStokKeluarBulanIni' => (int) (clone $stokKeluarBulanIni)->sum('jumlah'),
            'transaksiKeluarBulanIni' => (clone $stokKeluarBulanIni)->count(),
            'barangStokMenipis' => Barang::query()
                ->where('stok', '<=', 10)
                ->orderBy('stok')
                ->orderBy('nama_barang')
                ->limit(5)
                ->get(),
            'stokMasukTerbaru' => StokMasuk::query()
                ->with(['barang', 'supplier', 'pengguna'])
                ->orderByDesc('tgl_masuk')
                ->orderByDesc('id_masuk')
                ->limit(5)
                ->get(),
            'stokKeluarTerbaru' => StokKeluar::query()
                ->with(['barang', 'pengguna'])
                ->orderByDesc('tgl_keluar')
                ->orderByDesc('id_keluar')
                ->limit(5)
                ->get(),
        ]);
    }
}
