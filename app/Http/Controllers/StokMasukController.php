<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStokMasukRequest;
use App\Models\Barang;
use App\Models\StokMasuk;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Controller pengelolaan transaksi stok masuk.
 */
class StokMasukController extends Controller
{
    /**
     * Tampilkan daftar riwayat stok masuk dengan pencarian dan filter tanggal.
     */
    public function index(Request $request): View
    {
        $pencarian = trim((string) $request->query('search', ''));
        $tanggalMulai = trim((string) $request->query('tanggal_mulai', ''));
        $tanggalSelesai = trim((string) $request->query('tanggal_selesai', ''));

        $daftarStokMasuk = StokMasuk::query()
            ->with(['barang', 'supplier', 'pengguna'])
            ->when($pencarian !== '', function ($query) use ($pencarian): void {
                $query->where(function ($subQuery) use ($pencarian): void {
                    $subQuery->whereHas('barang', function ($q) use ($pencarian): void {
                        $q->where('nama_barang', 'like', "%{$pencarian}%")
                            ->orWhere('kategori', 'like', "%{$pencarian}%");
                    })
                        ->orWhereHas('supplier', function ($q) use ($pencarian): void {
                            $q->where('nama_supplier', 'like', "%{$pencarian}%");
                        })
                        ->orWhereHas('pengguna', function ($q) use ($pencarian): void {
                            $q->where('username', 'like', "%{$pencarian}%");
                        });
                });
            })
            ->when($tanggalMulai !== '', function ($query) use ($tanggalMulai): void {
                $query->whereDate('tgl_masuk', '>=', $tanggalMulai);
            })
            ->when($tanggalSelesai !== '', function ($query) use ($tanggalSelesai): void {
                $query->whereDate('tgl_masuk', '<=', $tanggalSelesai);
            })
            ->orderByDesc('tgl_masuk')
            ->orderByDesc('id_masuk')
            ->paginate(10)
            ->withQueryString();

        return view('stok-masuk.index', [
            'daftarStokMasuk' => $daftarStokMasuk,
            'pencarian' => $pencarian,
            'tanggalMulai' => $tanggalMulai,
            'tanggalSelesai' => $tanggalSelesai,
        ]);
    }

    /**
     * Tampilkan formulir pencatatan transaksi stok masuk baru.
     */
    public function create(): View
    {
        return view('stok-masuk.create', [
            'daftarBarang' => Barang::query()->orderBy('nama_barang')->get(),
            'daftarSupplier' => Supplier::query()->orderBy('nama_supplier')->get(),
        ]);
    }

    /**
     * Simpan transaksi stok masuk baru dan tambah stok barang secara atomic.
     */
    public function store(StoreStokMasukRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['id_user'] = auth()->id();

        DB::transaction(function () use ($data): void {
            $barang = Barang::query()
                ->where('id_barang', $data['id_barang'])
                ->lockForUpdate()
                ->firstOrFail();

            StokMasuk::create($data);
            $barang->increment('stok', (int) $data['jumlah']);
        });

        return redirect()
            ->route('stok-masuk.index')
            ->with('success', 'Transaksi stok masuk berhasil dicatat dan stok barang telah bertambah.');
    }

    /**
     * Hapus transaksi stok masuk dan kurangi stok barang secara atomic jika stok mencukupi.
     */
    public function destroy(StokMasuk $stokMasuk): RedirectResponse
    {
        $gagalPesan = DB::transaction(function () use ($stokMasuk): ?string {
            $transaksi = StokMasuk::query()
                ->where('id_masuk', $stokMasuk->id_masuk)
                ->lockForUpdate()
                ->firstOrFail();

            $barang = Barang::query()
                ->where('id_barang', $transaksi->id_barang)
                ->lockForUpdate()
                ->firstOrFail();

            if ($barang->stok < $transaksi->jumlah) {
                return "Transaksi stok masuk tidak dapat dihapus karena stok barang \"{$barang->nama_barang}\" saat ini ({$barang->stok} {$barang->satuan}) lebih kecil dari jumlah masuk ({$transaksi->jumlah} {$barang->satuan}).";
            }

            $jumlah = $transaksi->jumlah;
            $transaksi->delete();
            $barang->decrement('stok', $jumlah);

            return null;
        });

        if ($gagalPesan !== null) {
            return redirect()
                ->route('stok-masuk.index')
                ->with('error', $gagalPesan);
        }

        return redirect()
            ->route('stok-masuk.index')
            ->with('success', 'Transaksi stok masuk berhasil dihapus dan stok barang telah disesuaikan.');
    }
}
