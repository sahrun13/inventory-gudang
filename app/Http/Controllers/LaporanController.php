<?php

namespace App\Http\Controllers;

use App\Http\Requests\LaporanFilterRequest;
use App\Models\Barang;
use App\Models\StokKeluar;
use App\Models\StokMasuk;
use App\Models\Supplier;
use Illuminate\View\View;

/**
 * Controller laporan rekapitulasi stok barang dan transaksi stok masuk/keluar.
 */
class LaporanController extends Controller
{
    /**
     * Tampilkan halaman laporan stok & transaksi dengan filter dan mode siap cetak.
     */
    public function index(LaporanFilterRequest $request): View
    {
        $validated = $request->validated();

        $jenis = (string) ($validated['jenis'] ?? 'semua');
        $tanggalMulai = trim((string) ($validated['tanggal_mulai'] ?? ''));
        $tanggalSelesai = trim((string) ($validated['tanggal_selesai'] ?? ''));
        $kategori = trim((string) ($validated['kategori'] ?? ''));
        $idSupplier = $validated['id_supplier'] ?? null;

        $daftarBarang = Barang::query()
            ->when($kategori !== '', fn ($q) => $q->where('kategori', $kategori))
            ->orderBy('nama_barang')
            ->get();

        $daftarStokMasuk = StokMasuk::query()
            ->with(['barang', 'supplier', 'pengguna'])
            ->when($tanggalMulai !== '', fn ($q) => $q->whereDate('tgl_masuk', '>=', $tanggalMulai))
            ->when($tanggalSelesai !== '', fn ($q) => $q->whereDate('tgl_masuk', '<=', $tanggalSelesai))
            ->when($kategori !== '', function ($q) use ($kategori): void {
                $q->whereHas('barang', fn ($sub) => $sub->where('kategori', $kategori));
            })
            ->when($idSupplier !== null && $idSupplier !== '', fn ($q) => $q->where('id_supplier', $idSupplier))
            ->orderByDesc('tgl_masuk')
            ->orderByDesc('id_masuk')
            ->get();

        $daftarStokKeluar = StokKeluar::query()
            ->with(['barang', 'pengguna'])
            ->when($tanggalMulai !== '', fn ($q) => $q->whereDate('tgl_keluar', '>=', $tanggalMulai))
            ->when($tanggalSelesai !== '', fn ($q) => $q->whereDate('tgl_keluar', '<=', $tanggalSelesai))
            ->when($kategori !== '', function ($q) use ($kategori): void {
                $q->whereHas('barang', fn ($sub) => $sub->where('kategori', $kategori));
            })
            ->orderByDesc('tgl_keluar')
            ->orderByDesc('id_keluar')
            ->get();

        $daftarKategori = Barang::query()
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        $daftarSupplier = Supplier::query()
            ->orderBy('nama_supplier')
            ->get();

        $totalNilaiStok = $daftarBarang->sum(fn (Barang $barang): float => (float) $barang->stok * (float) $barang->harga);

        return view('laporan.index', [
            'jenis' => $jenis,
            'tanggalMulai' => $tanggalMulai,
            'tanggalSelesai' => $tanggalSelesai,
            'kategoriTerpilih' => $kategori,
            'supplierTerpilih' => $idSupplier,
            'daftarKategori' => $daftarKategori,
            'daftarSupplier' => $daftarSupplier,
            'daftarBarang' => $daftarBarang,
            'daftarStokMasuk' => $daftarStokMasuk,
            'daftarStokKeluar' => $daftarStokKeluar,
            'totalUnitStok' => (int) $daftarBarang->sum('stok'),
            'totalNilaiStok' => $totalNilaiStok,
            'totalUnitMasuk' => (int) $daftarStokMasuk->sum('jumlah'),
            'totalUnitKeluar' => (int) $daftarStokKeluar->sum('jumlah'),
        ]);
    }
}
