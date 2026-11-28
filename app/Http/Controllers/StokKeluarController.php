<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStokKeluarRequest;
use App\Models\Barang;
use App\Models\StokKeluar;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Controller pengelolaan transaksi stok keluar.
 */
class StokKeluarController extends Controller
{
    /**
     * Tampilkan daftar riwayat stok keluar dengan pencarian dan filter tanggal.
     */
    public function index(Request $request): View
    {
        $pencarian = trim((string) $request->query('search', ''));
        $tanggalMulai = trim((string) $request->query('tanggal_mulai', ''));
        $tanggalSelesai = trim((string) $request->query('tanggal_selesai', ''));

        $daftarStokKeluar = StokKeluar::query()
            ->with(['barang', 'pengguna'])
            ->when($pencarian !== '', function ($query) use ($pencarian): void {
                $query->where(function ($subQuery) use ($pencarian): void {
                    $subQuery->where('keterangan', 'like', "%{$pencarian}%")
                        ->orWhereHas('barang', function ($q) use ($pencarian): void {
                            $q->where('nama_barang', 'like', "%{$pencarian}%")
                                ->orWhere('kategori', 'like', "%{$pencarian}%");
                        })
                        ->orWhereHas('pengguna', function ($q) use ($pencarian): void {
                            $q->where('username', 'like', "%{$pencarian}%");
                        });
                });
            })
            ->when($tanggalMulai !== '', function ($query) use ($tanggalMulai): void {
                $query->whereDate('tgl_keluar', '>=', $tanggalMulai);
            })
            ->when($tanggalSelesai !== '', function ($query) use ($tanggalSelesai): void {
                $query->whereDate('tgl_keluar', '<=', $tanggalSelesai);
            })
            ->orderByDesc('tgl_keluar')
            ->orderByDesc('id_keluar')
            ->paginate(10)
            ->withQueryString();

        return view('stok-keluar.index', [
            'daftarStokKeluar' => $daftarStokKeluar,
            'pencarian' => $pencarian,
            'tanggalMulai' => $tanggalMulai,
            'tanggalSelesai' => $tanggalSelesai,
        ]);
    }

    /**
     * Tampilkan formulir pencatatan transaksi stok keluar baru.
     */
    public function create(): View
    {
        return view('stok-keluar.create', [
            'daftarBarang' => Barang::query()->orderBy('nama_barang')->get(),
        ]);
    }

    /**
     * Simpan transaksi stok keluar baru.
     * Pengurangan stok dilakukan otomatis oleh trigger MySQL trg_stok_keluar.
     */
    public function store(StoreStokKeluarRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['id_user'] = auth()->id();

        try {
            $pesanStokKurang = DB::transaction(function () use ($data): ?string {
                $barang = Barang::query()
                    ->where('id_barang', $data['id_barang'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($barang->stok < (int) $data['jumlah']) {
                    return "Stok barang \"{$barang->nama_barang}\" tidak mencukupi. Stok tersedia saat ini: {$barang->stok} {$barang->satuan}.";
                }

                // Trigger MySQL trg_cek_stok_keluar & trg_stok_keluar akan memvalidasi dan mengurangi stok otomatis.
                StokKeluar::create($data);

                return null;
            });

            if ($pesanStokKurang !== null) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->withErrors(['jumlah' => $pesanStokKurang])
                    ->with('error', $pesanStokKurang);
            }
        } catch (QueryException $e) {
            $sqlState = $e->errorInfo[0] ?? $e->getCode();

            $pesanError = $sqlState === '45000'
                ? 'Transaksi ditolak oleh sistem: stok barang tidak mencukupi atau jumlah keluar tidak valid.'
                : 'Terjadi kesalahan database saat menyimpan transaksi stok keluar.';

            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['jumlah' => $pesanError])
                ->with('error', $pesanError);
        }

        return redirect()
            ->route('stok-keluar.index')
            ->with('success', 'Transaksi stok keluar berhasil dicatat dan stok barang telah berkurang.');
    }

    /**
     * Hapus transaksi stok keluar dan kembalikan stok barang secara atomic.
     */
    public function destroy(StokKeluar $stokKeluar): RedirectResponse
    {
        DB::transaction(function () use ($stokKeluar): void {
            $transaksi = StokKeluar::query()
                ->where('id_keluar', $stokKeluar->id_keluar)
                ->lockForUpdate()
                ->firstOrFail();

            $barang = Barang::query()
                ->where('id_barang', $transaksi->id_barang)
                ->lockForUpdate()
                ->firstOrFail();

            $jumlah = $transaksi->jumlah;
            $transaksi->delete();
            $barang->increment('stok', $jumlah);
        });

        return redirect()
            ->route('stok-keluar.index')
            ->with('success', 'Transaksi stok keluar berhasil dihapus dan stok barang telah dikembalikan.');
    }
}
