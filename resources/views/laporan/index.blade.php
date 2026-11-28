@extends('layouts.app')

@section('title', 'Laporan Stok & Transaksi')
@section('header', 'Laporan Stok & Transaksi')

@section('content')
<div class="space-y-6">

    {{-- Header Khusus Mode Cetak --}}
    <div class="hidden border-b-2 border-slate-800 pb-4 print:block">
        <div class="flex items-start justify-between">
            <div>
                <h1 class="text-xl font-bold text-slate-900">LAPORAN STOK &amp; TRANSAKSI INVENTORY GUDANG</h1>
                <p class="mt-1 text-xs text-slate-600">
                    Periode:
                    {{ $tanggalMulai ? \Carbon\Carbon::parse($tanggalMulai)->format('d/m/Y') : 'Semua Tanggal' }}
                    s/d
                    {{ $tanggalSelesai ? \Carbon\Carbon::parse($tanggalSelesai)->format('d/m/Y') : 'Sekarang' }}
                    @if ($kategoriTerpilih)
                        &bull; Kategori: {{ $kategoriTerpilih }}
                    @endif
                </p>
            </div>
            <div class="text-right text-xs text-slate-600">
                <p>Dicetak oleh: <span class="font-semibold">{{ auth()->user()->username }}</span></p>
                <p>Tanggal cetak: {{ now()->format('d/m/Y H:i') }}</p>
            </div>
        </div>
    </div>

    {{-- Panel Filter Laporan (Disembunyikan saat cetak) --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs print:hidden">
        <form method="GET" action="{{ route('laporan.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
                <div>
                    <label for="jenis" class="block text-xs font-medium text-slate-600 mb-1">Jenis Laporan</label>
                    <select id="jenis" name="jenis"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                        <option value="semua" @selected($jenis === 'semua')>Semua Laporan</option>
                        <option value="stok" @selected($jenis === 'stok')>Rekap Stok Barang</option>
                        <option value="masuk" @selected($jenis === 'masuk')>Transaksi Stok Masuk</option>
                        <option value="keluar" @selected($jenis === 'keluar')>Transaksi Stok Keluar</option>
                    </select>
                    <x-form-error name="jenis" />
                </div>

                <div>
                    <label for="tanggal_mulai" class="block text-xs font-medium text-slate-600 mb-1">Dari Tanggal</label>
                    <input id="tanggal_mulai" name="tanggal_mulai" type="date" value="{{ $tanggalMulai }}"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    <x-form-error name="tanggal_mulai" />
                </div>

                <div>
                    <label for="tanggal_selesai" class="block text-xs font-medium text-slate-600 mb-1">Sampai Tanggal</label>
                    <input id="tanggal_selesai" name="tanggal_selesai" type="date" value="{{ $tanggalSelesai }}"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    <x-form-error name="tanggal_selesai" />
                </div>

                <div>
                    <label for="kategori" class="block text-xs font-medium text-slate-600 mb-1">Kategori Barang</label>
                    <select id="kategori" name="kategori"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                        <option value="">Semua Kategori</option>
                        @foreach ($daftarKategori as $kat)
                            <option value="{{ $kat }}" @selected($kat === $kategoriTerpilih)>{{ $kat }}</option>
                        @endforeach
                    </select>
                    <x-form-error name="kategori" />
                </div>

                <div>
                    <label for="id_supplier" class="block text-xs font-medium text-slate-600 mb-1">Supplier (Stok Masuk)</label>
                    <select id="id_supplier" name="id_supplier"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                        <option value="">Semua Supplier</option>
                        @foreach ($daftarSupplier as $sup)
                            <option value="{{ $sup->id_supplier }}" @selected((string) $sup->id_supplier === (string) $supplierTerpilih)>
                                {{ $sup->nama_supplier }}
                            </option>
                        @endforeach
                    </select>
                    <x-form-error name="id_supplier" />
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-slate-100">
                <div class="flex flex-wrap items-center gap-2">
                    <button type="submit"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-slate-800 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-slate-700 transition cursor-pointer">
                        Tampilkan Laporan
                    </button>
                    @if ($jenis !== 'semua' || $tanggalMulai || $tanggalSelesai || $kategoriTerpilih || $supplierTerpilih)
                        <a href="{{ route('laporan.index') }}"
                            class="inline-flex items-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 shadow-2xs hover:bg-slate-50 transition">
                            Reset Filter
                        </a>
                    @endif
                </div>

                <button type="button" onclick="window.print()"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 transition cursor-pointer">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                    </svg>
                    Cetak Laporan
                </button>
            </div>
        </form>
    </div>

    {{-- Ringkasan Angka Laporan --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs">
            <p class="text-xs font-medium text-slate-500">Total Jenis Barang</p>
            <p class="mt-1 text-xl font-bold text-slate-900">{{ number_format($daftarBarang->count()) }}</p>
            <p class="text-xs text-slate-500">Total unit: {{ number_format($totalUnitStok) }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs">
            <p class="text-xs font-medium text-slate-500">Estimasi Nilai Stok</p>
            <p class="mt-1 text-xl font-bold text-slate-900">Rp {{ number_format($totalNilaiStok, 0, ',', '.') }}</p>
            <p class="text-xs text-slate-500">Berdasarkan stok saat ini</p>
        </div>
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50/40 p-4 shadow-2xs">
            <p class="text-xs font-medium text-emerald-700">Total Stok Masuk</p>
            <p class="mt-1 text-xl font-bold text-emerald-800">+{{ number_format($totalUnitMasuk) }}</p>
            <p class="text-xs text-emerald-700">{{ number_format($daftarStokMasuk->count()) }} transaksi</p>
        </div>
        <div class="rounded-2xl border border-rose-200 bg-rose-50/40 p-4 shadow-2xs">
            <p class="text-xs font-medium text-rose-700">Total Stok Keluar</p>
            <p class="mt-1 text-xl font-bold text-rose-800">-{{ number_format($totalUnitKeluar) }}</p>
            <p class="text-xs text-rose-700">{{ number_format($daftarStokKeluar->count()) }} transaksi</p>
        </div>
    </div>

    {{-- 1. Rekapitulasi Stok Barang Saat Ini --}}
    @if ($jenis === 'semua' || $jenis === 'stok')
        <section class="rounded-2xl border border-slate-200 bg-white shadow-2xs overflow-hidden">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="text-sm font-semibold text-slate-900">Rekapitulasi Stok Barang Saat Ini</h2>
                <p class="text-xs text-slate-500 mt-0.5">Menampilkan {{ number_format($daftarBarang->count()) }} data barang</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left">No</th>
                            <th class="px-5 py-3 text-left">Nama Barang</th>
                            <th class="px-5 py-3 text-left">Kategori</th>
                            <th class="px-5 py-3 text-right">Stok</th>
                            <th class="px-5 py-3 text-left">Satuan</th>
                            <th class="px-5 py-3 text-right">Harga Satuan</th>
                            <th class="px-5 py-3 text-right">Nilai Stok</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($daftarBarang as $barang)
                            <tr>
                                <td class="px-5 py-3 text-slate-500">{{ $loop->iteration }}</td>
                                <td class="px-5 py-3 font-medium text-slate-900">{{ $barang->nama_barang }}</td>
                                <td class="px-5 py-3 text-slate-600">{{ $barang->kategori }}</td>
                                <td class="px-5 py-3 text-right font-semibold {{ $barang->stok <= 10 ? 'text-red-600' : 'text-slate-900' }}">
                                    {{ number_format($barang->stok) }}
                                </td>
                                <td class="px-5 py-3 text-slate-600">{{ $barang->satuan }}</td>
                                <td class="px-5 py-3 text-right text-slate-700">Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                                <td class="px-5 py-3 text-right font-medium text-slate-900">
                                    Rp {{ number_format($barang->stok * $barang->harga, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-8 text-center text-xs text-slate-500">Tidak ada data barang sesuai filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    {{-- 2. Laporan Transaksi Stok Masuk --}}
    @if ($jenis === 'semua' || $jenis === 'masuk')
        <section class="rounded-2xl border border-slate-200 bg-white shadow-2xs overflow-hidden">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="text-sm font-semibold text-slate-900">Laporan Transaksi Stok Masuk</h2>
                <p class="text-xs text-slate-500 mt-0.5">Total {{ number_format($daftarStokMasuk->count()) }} transaksi (+{{ number_format($totalUnitMasuk) }} unit)</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left">No</th>
                            <th class="px-5 py-3 text-left">Tanggal</th>
                            <th class="px-5 py-3 text-left">Barang</th>
                            <th class="px-5 py-3 text-left">Supplier</th>
                            <th class="px-5 py-3 text-right">Jumlah</th>
                            <th class="px-5 py-3 text-left">Pencatat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($daftarStokMasuk as $masuk)
                            <tr>
                                <td class="px-5 py-3 text-slate-500">{{ $loop->iteration }}</td>
                                <td class="px-5 py-3 whitespace-nowrap text-slate-700">{{ $masuk->tgl_masuk?->format('d/m/Y') }}</td>
                                <td class="px-5 py-3 font-medium text-slate-900">{{ $masuk->barang?->nama_barang ?? '-' }}</td>
                                <td class="px-5 py-3 text-slate-600">{{ $masuk->supplier?->nama_supplier ?? '-' }}</td>
                                <td class="px-5 py-3 text-right font-semibold text-emerald-700">
                                    +{{ number_format($masuk->jumlah) }} {{ $masuk->barang?->satuan ?? '' }}
                                </td>
                                <td class="px-5 py-3 text-slate-600">{{ $masuk->pengguna?->username ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-8 text-center text-xs text-slate-500">Tidak ada transaksi stok masuk pada periode/filter ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    {{-- 3. Laporan Transaksi Stok Keluar --}}
    @if ($jenis === 'semua' || $jenis === 'keluar')
        <section class="rounded-2xl border border-slate-200 bg-white shadow-2xs overflow-hidden">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="text-sm font-semibold text-slate-900">Laporan Transaksi Stok Keluar</h2>
                <p class="text-xs text-slate-500 mt-0.5">Total {{ number_format($daftarStokKeluar->count()) }} transaksi (-{{ number_format($totalUnitKeluar) }} unit)</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left">No</th>
                            <th class="px-5 py-3 text-left">Tanggal</th>
                            <th class="px-5 py-3 text-left">Barang</th>
                            <th class="px-5 py-3 text-right">Jumlah</th>
                            <th class="px-5 py-3 text-left">Keterangan</th>
                            <th class="px-5 py-3 text-left">Pencatat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($daftarStokKeluar as $keluar)
                            <tr>
                                <td class="px-5 py-3 text-slate-500">{{ $loop->iteration }}</td>
                                <td class="px-5 py-3 whitespace-nowrap text-slate-700">{{ $keluar->tgl_keluar?->format('d/m/Y') }}</td>
                                <td class="px-5 py-3 font-medium text-slate-900">{{ $keluar->barang?->nama_barang ?? '-' }}</td>
                                <td class="px-5 py-3 text-right font-semibold text-rose-700">
                                    -{{ number_format($keluar->jumlah) }} {{ $keluar->barang?->satuan ?? '' }}
                                </td>
                                <td class="px-5 py-3 text-slate-600">{{ $keluar->keterangan ?: '-' }}</td>
                                <td class="px-5 py-3 text-slate-600">{{ $keluar->pengguna?->username ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-8 text-center text-xs text-slate-500">Tidak ada transaksi stok keluar pada periode/filter ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @endif
</div>
@endsection
