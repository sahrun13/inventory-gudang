@extends('layouts.app')

@section('title', 'Riwayat Stok Keluar')
@section('header', 'Transaksi Stok Keluar')

@section('content')
<div class="space-y-5">

    {{-- Toolbar: Pencarian + Filter Tanggal --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
        <form method="GET" action="{{ route('stok-keluar.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-12 lg:items-end">
            <div class="sm:col-span-2 lg:col-span-5">
                <label for="search" class="block text-xs font-medium text-slate-600 mb-1">Cari Transaksi</label>
                <input
                    id="search" name="search" type="text"
                    value="{{ $pencarian }}"
                    placeholder="Nama barang, kategori, keterangan, atau pencatat…"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >
            </div>
            <div class="lg:col-span-2">
                <label for="tanggal_mulai" class="block text-xs font-medium text-slate-600 mb-1">Dari Tanggal</label>
                <input
                    id="tanggal_mulai" name="tanggal_mulai" type="date"
                    value="{{ $tanggalMulai }}"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >
            </div>
            <div class="lg:col-span-2">
                <label for="tanggal_selesai" class="block text-xs font-medium text-slate-600 mb-1">Sampai Tanggal</label>
                <input
                    id="tanggal_selesai" name="tanggal_selesai" type="date"
                    value="{{ $tanggalSelesai }}"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >
            </div>
            <div class="sm:col-span-2 lg:col-span-3 flex gap-2">
                <button type="submit"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-slate-800 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-slate-700 transition cursor-pointer">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                    Filter
                </button>
                @if ($pencarian || $tanggalMulai || $tanggalSelesai)
                    <a href="{{ route('stok-keluar.index') }}"
                        class="inline-flex items-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 shadow-2xs hover:bg-slate-50 transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Tabel Riwayat Stok Keluar --}}
    <div class="rounded-2xl border border-slate-200 bg-white shadow-2xs overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="text-sm font-semibold text-slate-900">Riwayat Stok Keluar</h2>
                <p class="text-xs text-slate-500 mt-0.5">Total {{ $daftarStokKeluar->total() }} transaksi ditemukan</p>
            </div>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('stok-keluar.create') }}"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    Catat Stok Keluar
                </a>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 text-left">No</th>
                        <th class="px-5 py-3 text-left">Tanggal Keluar</th>
                        <th class="px-5 py-3 text-left">Barang</th>
                        <th class="px-5 py-3 text-right">Jumlah</th>
                        <th class="px-5 py-3 text-left">Keterangan</th>
                        <th class="px-5 py-3 text-left">Dicatat Oleh</th>
                        @if (auth()->user()->isAdmin())
                            <th class="px-5 py-3 text-center">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($daftarStokKeluar as $transaksi)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-5 py-3.5 text-slate-500">{{ $daftarStokKeluar->firstItem() + $loop->index }}</td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-slate-700">
                                {{ $transaksi->tgl_keluar?->format('d/m/Y') }}
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-slate-900">{{ $transaksi->barang?->nama_barang ?? '-' }}</div>
                                @if ($transaksi->barang)
                                    <div class="text-xs text-slate-500">{{ $transaksi->barang->kategori }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <span class="inline-flex items-center rounded-full bg-rose-50 px-2.5 py-0.5 text-xs font-semibold text-rose-700 ring-1 ring-inset ring-rose-600/20">
                                    -{{ number_format($transaksi->jumlah) }} {{ $transaksi->barang?->satuan ?? '' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $transaksi->keterangan ?: '-' }}</td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $transaksi->pengguna?->username ?? '-' }}</td>
                            @if (auth()->user()->isAdmin())
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center justify-center">
                                        <form method="POST" action="{{ route('stok-keluar.destroy', $transaksi) }}"
                                            onsubmit="return confirm('Hapus transaksi stok keluar {{ addslashes($transaksi->barang?->nama_barang ?? '') }} sebanyak {{ $transaksi->jumlah }}? Stok barang akan dikembalikan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex items-center rounded-lg border border-red-200 bg-white px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50 hover:border-red-300 transition cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->isAdmin() ? 7 : 6 }}" class="px-5 py-12 text-center text-sm text-slate-500">
                                <div class="flex flex-col items-center gap-2">
                                    <svg class="h-10 w-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5"/></svg>
                                    <span>Belum ada riwayat transaksi stok keluar{{ $pencarian ? " untuk pencarian \"$pencarian\"" : '' }}.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($daftarStokKeluar->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">
                {{ $daftarStokKeluar->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
