@extends('layouts.app')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
    <div class="space-y-6">
        {{-- Kartu Sambutan & Aksi Cepat --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700">
                        <span class="h-2 w-2 rounded-full bg-indigo-600"></span>
                        Sesi Aktif
                    </div>
                    <h2 class="mt-3 text-xl font-bold text-slate-900 sm:text-2xl">
                        Selamat datang, {{ $pengguna->username }}!
                    </h2>
                    <p class="mt-1 text-sm text-slate-600">
                        @if ($pengguna->isAdmin())
                            Anda masuk sebagai <span class="font-semibold text-slate-800">Administrator</span> dengan akses penuh untuk mengelola data barang, supplier, transaksi stok, laporan, dan pengguna.
                        @else
                            Anda masuk sebagai <span class="font-semibold text-slate-800">Pimpinan</span> dengan akses pemantauan dashboard, data barang, supplier, riwayat transaksi stok, serta cetak laporan.
                        @endif
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    @if ($pengguna->isAdmin())
                        <a href="{{ route('stok-masuk.create') }}"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-emerald-700 transition">
                            + Catat Stok Masuk
                        </a>
                        <a href="{{ route('stok-keluar.create') }}"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-rose-600 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-rose-700 transition">
                            - Catat Stok Keluar
                        </a>
                    @endif
                    <a href="{{ route('laporan.index') }}"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                        Buka Laporan
                    </a>
                </div>
            </div>
        </section>

        {{-- Kartu Ringkasan Statistik Inventori --}}
        <section aria-label="Ringkasan Inventori">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Total Jenis Barang</p>
                    <p class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($totalBarang) }}</p>
                    <p class="mt-1 text-xs text-slate-500">Total stok: <span class="font-semibold text-slate-700">{{ number_format($totalStok) }}</span> unit</p>
                </div>

                <div class="rounded-2xl border {{ $barangStokMenipisCount > 0 ? 'border-amber-200 bg-amber-50/50' : 'border-slate-200 bg-white' }} p-5 shadow-2xs">
                    <p class="text-xs font-medium uppercase tracking-wide {{ $barangStokMenipisCount > 0 ? 'text-amber-700' : 'text-slate-500' }}">Stok Menipis (&le; 10)</p>
                    <p class="mt-2 text-2xl font-bold {{ $barangStokMenipisCount > 0 ? 'text-amber-700' : 'text-slate-900' }}">{{ number_format($barangStokMenipisCount) }}</p>
                    <p class="mt-1 text-xs {{ $barangStokHabisCount > 0 ? 'text-red-600 font-medium' : 'text-slate-500' }}">
                        {{ number_format($barangStokHabisCount) }} barang stok habis (0)
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Total Supplier</p>
                    <p class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($totalSupplier) }}</p>
                    <a href="{{ route('supplier.index') }}" class="mt-1 inline-block text-xs font-medium text-indigo-600 hover:text-indigo-800">
                        Lihat daftar supplier →
                    </a>
                </div>

                <div class="rounded-2xl border border-emerald-200 bg-emerald-50/40 p-5 shadow-2xs">
                    <p class="text-xs font-medium uppercase tracking-wide text-emerald-700">Stok Masuk Bulan Ini</p>
                    <p class="mt-2 text-2xl font-bold text-emerald-800">+{{ number_format($totalStokMasukBulanIni) }}</p>
                    <p class="mt-1 text-xs text-emerald-700">{{ number_format($transaksiMasukBulanIni) }} transaksi masuk</p>
                </div>

                <div class="rounded-2xl border border-rose-200 bg-rose-50/40 p-5 shadow-2xs">
                    <p class="text-xs font-medium uppercase tracking-wide text-rose-700">Stok Keluar Bulan Ini</p>
                    <p class="mt-2 text-2xl font-bold text-rose-800">-{{ number_format($totalStokKeluarBulanIni) }}</p>
                    <p class="mt-1 text-xs text-rose-700">{{ number_format($transaksiKeluarBulanIni) }} transaksi keluar</p>
                </div>
            </div>
        </section>

        {{-- Daftar Barang Stok Menipis / Habis --}}
        <section class="rounded-2xl border border-slate-200 bg-white shadow-2xs overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <div>
                    <h3 class="text-sm font-semibold text-slate-900">Peringatan Stok Menipis &amp; Habis</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Barang dengan stok saat ini 10 unit atau kurang</p>
                </div>
                <a href="{{ route('barang.index') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-800">
                    Lihat Semua Barang →
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left">Nama Barang</th>
                            <th class="px-5 py-3 text-left">Kategori</th>
                            <th class="px-5 py-3 text-right">Sisa Stok</th>
                            <th class="px-5 py-3 text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($barangStokMenipis as $item)
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-5 py-3 font-medium text-slate-900">{{ $item->nama_barang }}</td>
                                <td class="px-5 py-3 text-slate-600">{{ $item->kategori }}</td>
                                <td class="px-5 py-3 text-right font-semibold {{ $item->stok <= 0 ? 'text-red-600' : 'text-amber-600' }}">
                                    {{ number_format($item->stok) }} {{ $item->satuan }}
                                </td>
                                <td class="px-5 py-3">
                                    @if ($item->stok <= 0)
                                        <span class="inline-flex rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/20">Habis</span>
                                    @else
                                        <span class="inline-flex rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-medium text-amber-700 ring-1 ring-inset ring-amber-600/20">Menipis</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-6 text-center text-xs text-slate-500">
                                    Semua stok barang berada dalam kondisi aman (&gt; 10 unit).
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Ringkasan Transaksi Terbaru --}}
        <section class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            {{-- Stok Masuk Terbaru --}}
            <div class="rounded-2xl border border-slate-200 bg-white shadow-2xs overflow-hidden">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">Stok Masuk Terbaru</h3>
                        <p class="text-xs text-slate-500 mt-0.5">5 transaksi penerimaan barang terakhir</p>
                    </div>
                    <a href="{{ route('stok-masuk.index') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-800">
                        Lihat Semua →
                    </a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($stokMasukTerbaru as $masuk)
                        <div class="flex items-center justify-between px-5 py-3.5 text-sm">
                            <div class="min-w-0">
                                <p class="truncate font-medium text-slate-900">{{ $masuk->barang?->nama_barang ?? '-' }}</p>
                                <p class="text-xs text-slate-500">
                                    {{ $masuk->tgl_masuk?->format('d/m/Y') }} &bull; {{ $masuk->supplier?->nama_supplier ?? '-' }}
                                </p>
                            </div>
                            <span class="ml-3 shrink-0 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">
                                +{{ number_format($masuk->jumlah) }} {{ $masuk->barang?->satuan ?? '' }}
                            </span>
                        </div>
                    @empty
                        <div class="px-5 py-8 text-center text-xs text-slate-500">
                            Belum ada transaksi stok masuk.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Stok Keluar Terbaru --}}
            <div class="rounded-2xl border border-slate-200 bg-white shadow-2xs overflow-hidden">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">Stok Keluar Terbaru</h3>
                        <p class="text-xs text-slate-500 mt-0.5">5 transaksi pengeluaran barang terakhir</p>
                    </div>
                    <a href="{{ route('stok-keluar.index') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-800">
                        Lihat Semua →
                    </a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($stokKeluarTerbaru as $keluar)
                        <div class="flex items-center justify-between px-5 py-3.5 text-sm">
                            <div class="min-w-0">
                                <p class="truncate font-medium text-slate-900">{{ $keluar->barang?->nama_barang ?? '-' }}</p>
                                <p class="truncate text-xs text-slate-500">
                                    {{ $keluar->tgl_keluar?->format('d/m/Y') }}{{ $keluar->keterangan ? ' • ' . $keluar->keterangan : '' }}
                                </p>
                            </div>
                            <span class="ml-3 shrink-0 rounded-full bg-rose-50 px-2.5 py-0.5 text-xs font-semibold text-rose-700">
                                -{{ number_format($keluar->jumlah) }} {{ $keluar->barang?->satuan ?? '' }}
                            </span>
                        </div>
                    @empty
                        <div class="px-5 py-8 text-center text-xs text-slate-500">
                            Belum ada transaksi stok keluar.
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    </div>
@endsection
