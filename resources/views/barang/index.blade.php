@extends('layouts.app')

@section('title', 'Data Barang')
@section('header', 'Data Barang')

@section('content')
<div class="space-y-5">

    {{-- Toolbar: Pencarian + Filter + Tombol Tambah --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
        <form method="GET" action="{{ route('barang.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
            <div class="flex-1">
                <label for="search" class="block text-xs font-medium text-slate-600 mb-1">Cari Barang</label>
                <input
                    id="search" name="search" type="text"
                    value="{{ $pencarian }}"
                    placeholder="Nama, kategori, atau satuan…"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >
            </div>
            <div>
                <label for="kategori" class="block text-xs font-medium text-slate-600 mb-1">Kategori</label>
                <select id="kategori" name="kategori"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    <option value="">Semua Kategori</option>
                    @foreach ($daftarKategori as $kat)
                        <option value="{{ $kat }}" @selected($kat === $kategoriTerpilih)>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-slate-800 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-slate-700 transition cursor-pointer">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                    Cari
                </button>
                @if ($pencarian || $kategoriTerpilih)
                    <a href="{{ route('barang.index') }}"
                        class="inline-flex items-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 shadow-2xs hover:bg-slate-50 transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Tabel Data Barang --}}
    <div class="rounded-2xl border border-slate-200 bg-white shadow-2xs overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="text-sm font-semibold text-slate-900">Daftar Barang</h2>
                <p class="text-xs text-slate-500 mt-0.5">Total {{ $daftarBarang->total() }} barang ditemukan</p>
            </div>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('barang.create') }}"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    Tambah Barang
                </a>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 text-left">No</th>
                        <th class="px-5 py-3 text-left">Nama Barang</th>
                        <th class="px-5 py-3 text-left">Kategori</th>
                        <th class="px-5 py-3 text-right">Stok</th>
                        <th class="px-5 py-3 text-right">Harga</th>
                        <th class="px-5 py-3 text-left">Satuan</th>
                        @if (auth()->user()->isAdmin())
                            <th class="px-5 py-3 text-center">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($daftarBarang as $barang)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-5 py-3.5 text-slate-500">{{ $daftarBarang->firstItem() + $loop->index }}</td>
                            <td class="px-5 py-3.5 font-medium text-slate-900">{{ $barang->nama_barang }}</td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-700">
                                    {{ $barang->kategori }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                @if ($barang->stok <= 10)
                                    <span class="font-semibold text-red-600">{{ number_format($barang->stok) }}</span>
                                @elseif ($barang->stok <= 50)
                                    <span class="font-semibold text-amber-600">{{ number_format($barang->stok) }}</span>
                                @else
                                    <span class="font-semibold text-emerald-700">{{ number_format($barang->stok) }}</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right text-slate-700">Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $barang->satuan }}</td>
                            @if (auth()->user()->isAdmin())
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('barang.edit', $barang) }}"
                                            class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700 transition">
                                            Ubah
                                        </a>
                                        <form method="POST" action="{{ route('barang.destroy', $barang) }}"
                                            onsubmit="return confirm('Hapus barang {{ addslashes($barang->nama_barang) }}? Tindakan ini tidak dapat dibatalkan.')">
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
                                    <svg class="h-10 w-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z"/></svg>
                                    <span>Tidak ada data barang{{ $pencarian ? " untuk pencarian \"$pencarian\"" : '' }}.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($daftarBarang->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">
                {{ $daftarBarang->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
