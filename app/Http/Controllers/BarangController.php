<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBarangRequest;
use App\Http\Requests\UpdateBarangRequest;
use App\Models\Barang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller pengelolaan data master barang.
 */
class BarangController extends Controller
{
    /**
     * Tampilkan daftar barang dengan pencarian dan filter kategori.
     */
    public function index(Request $request): View
    {
        $pencarian = trim((string) $request->query('search', ''));
        $kategori = trim((string) $request->query('kategori', ''));

        $daftarBarang = Barang::query()
            ->when($pencarian !== '', function ($query) use ($pencarian): void {
                $query->where(function ($subQuery) use ($pencarian): void {
                    $subQuery->where('nama_barang', 'like', "%{$pencarian}%")
                        ->orWhere('kategori', 'like', "%{$pencarian}%")
                        ->orWhere('satuan', 'like', "%{$pencarian}%");
                });
            })
            ->when($kategori !== '', function ($query) use ($kategori): void {
                $query->where('kategori', $kategori);
            })
            ->orderBy('nama_barang')
            ->paginate(10)
            ->withQueryString();

        $daftarKategori = Barang::query()
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('barang.index', [
            'daftarBarang' => $daftarBarang,
            'daftarKategori' => $daftarKategori,
            'pencarian' => $pencarian,
            'kategoriTerpilih' => $kategori,
        ]);
    }

    /**
     * Tampilkan formulir tambah barang baru.
     */
    public function create(): View
    {
        return view('barang.create');
    }

    /**
     * Simpan data barang baru dengan stok awal 0 (stok hanya berubah lewat transaksi).
     */
    public function store(StoreBarangRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['stok'] = 0;

        Barang::create($data);

        return redirect()
            ->route('barang.index')
            ->with('success', 'Data barang berhasil ditambahkan.');
    }

    /**
     * Tampilkan formulir ubah data barang.
     */
    public function edit(Barang $barang): View
    {
        return view('barang.edit', [
            'barang' => $barang,
        ]);
    }

    /**
     * Perbarui data barang tanpa mengubah kolom stok.
     */
    public function update(UpdateBarangRequest $request, Barang $barang): RedirectResponse
    {
        $barang->update($request->validated());

        return redirect()
            ->route('barang.index')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    /**
     * Hapus data barang jika tidak digunakan pada riwayat transaksi stok.
     */
    public function destroy(Barang $barang): RedirectResponse
    {
        $masihDigunakan = $barang->stokMasuk()->exists() || $barang->stokKeluar()->exists();

        return $this->deleteWithTransactionGuard(
            model: $barang,
            hasTransactions: $masihDigunakan,
            redirectRoute: 'barang.index',
            usedMessage: 'Data barang tidak dapat dihapus karena masih digunakan pada riwayat transaksi.',
            successMessage: 'Data barang berhasil dihapus.',
        );
    }
}
