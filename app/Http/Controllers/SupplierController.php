<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSupplierRequest;
use App\Http\Requests\UpdateSupplierRequest;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller pengelolaan data master supplier.
 */
class SupplierController extends Controller
{
    /**
     * Tampilkan daftar supplier dengan fitur pencarian.
     */
    public function index(Request $request): View
    {
        $pencarian = trim((string) $request->query('search', ''));

        $daftarSupplier = Supplier::query()
            ->when($pencarian !== '', function ($query) use ($pencarian): void {
                $query->where(function ($subQuery) use ($pencarian): void {
                    $subQuery->where('nama_supplier', 'like', "%{$pencarian}%")
                        ->orWhere('alamat', 'like', "%{$pencarian}%")
                        ->orWhere('no_hp', 'like', "%{$pencarian}%");
                });
            })
            ->orderBy('nama_supplier')
            ->paginate(10)
            ->withQueryString();

        return view('supplier.index', [
            'daftarSupplier' => $daftarSupplier,
            'pencarian' => $pencarian,
        ]);
    }

    /**
     * Tampilkan formulir tambah supplier baru.
     */
    public function create(): View
    {
        return view('supplier.create');
    }

    /**
     * Simpan data supplier baru.
     */
    public function store(StoreSupplierRequest $request): RedirectResponse
    {
        Supplier::create($request->validated());

        return redirect()
            ->route('supplier.index')
            ->with('success', 'Data supplier berhasil ditambahkan.');
    }

    /**
     * Tampilkan formulir ubah data supplier.
     */
    public function edit(Supplier $supplier): View
    {
        return view('supplier.edit', [
            'supplier' => $supplier,
        ]);
    }

    /**
     * Perbarui data supplier.
     */
    public function update(UpdateSupplierRequest $request, Supplier $supplier): RedirectResponse
    {
        $supplier->update($request->validated());

        return redirect()
            ->route('supplier.index')
            ->with('success', 'Data supplier berhasil diperbarui.');
    }

    /**
     * Hapus data supplier jika tidak digunakan pada riwayat transaksi stok masuk.
     */
    public function destroy(Supplier $supplier): RedirectResponse
    {
        $masihDigunakan = $supplier->stokMasuk()->exists();

        return $this->deleteWithTransactionGuard(
            model: $supplier,
            hasTransactions: $masihDigunakan,
            redirectRoute: 'supplier.index',
            usedMessage: 'Data supplier tidak dapat dihapus karena masih digunakan pada riwayat transaksi.',
            successMessage: 'Data supplier berhasil dihapus.',
        );
    }
}
