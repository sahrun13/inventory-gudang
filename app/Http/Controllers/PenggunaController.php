<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePenggunaRequest;
use App\Http\Requests\UpdatePenggunaRequest;
use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

/**
 * Controller pengelolaan akun pengguna (khusus role admin).
 */
class PenggunaController extends Controller
{
    /**
     * Tampilkan daftar pengguna dengan pencarian dan filter role.
     */
    public function index(Request $request): View
    {
        $pencarian = trim((string) $request->query('search', ''));
        $role = trim((string) $request->query('role', ''));

        $daftarPengguna = Pengguna::query()
            ->when($pencarian !== '', function ($query) use ($pencarian): void {
                $query->where('username', 'like', "%{$pencarian}%");
            })
            ->when(in_array($role, ['admin', 'pimpinan'], true), function ($query) use ($role): void {
                $query->where('role', $role);
            })
            ->orderBy('id_user')
            ->paginate(10)
            ->withQueryString();

        return view('pengguna.index', [
            'daftarPengguna' => $daftarPengguna,
            'pencarian' => $pencarian,
            'roleTerpilih' => $role,
        ]);
    }

    /**
     * Tampilkan formulir tambah pengguna baru.
     */
    public function create(): View
    {
        return view('pengguna.create');
    }

    /**
     * Simpan akun pengguna baru dengan password terenkripsi Bcrypt.
     */
    public function store(StorePenggunaRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);

        Pengguna::create($data);

        return redirect()
            ->route('pengguna.index')
            ->with('success', 'Data pengguna berhasil ditambahkan.');
    }

    /**
     * Tampilkan formulir ubah data pengguna.
     */
    public function edit(Pengguna $pengguna): View
    {
        return view('pengguna.edit', [
            'pengguna' => $pengguna,
        ]);
    }

    /**
     * Perbarui data pengguna (password hanya diubah jika diisi).
     */
    public function update(UpdatePenggunaRequest $request, Pengguna $pengguna): RedirectResponse
    {
        $data = $request->validated();

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $pengguna->update($data);

        return redirect()
            ->route('pengguna.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Hapus akun pengguna (cegah menghapus akun sendiri dan akun yang memiliki transaksi).
     */
    public function destroy(Request $request, Pengguna $pengguna): RedirectResponse
    {
        if ($pengguna->id_user === $request->user()?->id_user) {
            return redirect()
                ->route('pengguna.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang login.');
        }

        $masihDigunakan = $pengguna->stokMasuk()->exists() || $pengguna->stokKeluar()->exists();

        return $this->deleteWithTransactionGuard(
            model: $pengguna,
            hasTransactions: $masihDigunakan,
            redirectRoute: 'pengguna.index',
            usedMessage: 'Data pengguna tidak dapat dihapus karena masih digunakan pada riwayat transaksi.',
            successMessage: 'Data pengguna berhasil dihapus.',
        );
    }
}
