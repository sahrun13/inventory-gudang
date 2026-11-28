@extends('layouts.app')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
    <div class="space-y-6">
        {{-- Kartu Sambutan Pengguna --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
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
                            Anda masuk sebagai <span class="font-semibold text-slate-800">Administrator</span> dengan akses penuh untuk mengelola data barang, supplier, transaksi stok, laporan, dan manajemen pengguna.
                        @else
                            Anda masuk sebagai <span class="font-semibold text-slate-800">Pimpinan</span> dengan akses pemantauan dashboard, data barang, supplier, riwayat transaksi stok, serta cetak laporan.
                        @endif
                    </p>
                </div>

                <div class="shrink-0 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm">
                    <div class="text-xs font-medium uppercase tracking-wide text-slate-500">Hak Akses</div>
                    <div class="mt-1 font-semibold text-slate-900">
                        {{ $pengguna->isAdmin() ? 'Administrator (admin)' : 'Pimpinan (pimpinan)' }}
                    </div>
                </div>
            </div>
        </section>

        {{-- Ringkasan Modul Sesuai Role --}}
        <section>
            <div class="mb-3 flex items-center justify-between">
                <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-500">
                    Daftar Modul Aplikasi
                </h3>
                <span class="text-xs text-slate-500">Fase 1 &amp; 2 aktif</span>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50/60 p-5 shadow-2xs">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-emerald-900">Data Barang</span>
                        <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-700">Aktif</span>
                    </div>
                    <p class="mt-2 text-xs leading-relaxed text-emerald-800">
                        {{ $pengguna->isAdmin() ? 'Lihat, tambah, ubah, dan hapus data master barang.' : 'Lihat dan cari daftar master barang serta stok terkini.' }}
                    </p>
                    <a href="{{ route('barang.index') }}" class="mt-3 inline-flex items-center text-xs font-medium text-emerald-700 hover:text-emerald-900">
                        Buka Data Barang →
                    </a>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-slate-900">Data Supplier</span>
                        <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">Fase 2</span>
                    </div>
                    <p class="mt-2 text-xs leading-relaxed text-slate-600">
                        {{ $pengguna->isAdmin() ? 'Lihat, tambah, ubah, dan hapus data pemasok barang.' : 'Lihat dan cari daftar pemasok barang gudang.' }}
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-slate-900">Stok Masuk &amp; Keluar</span>
                        <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">Fase 3</span>
                    </div>
                    <p class="mt-2 text-xs leading-relaxed text-slate-600">
                        {{ $pengguna->isAdmin() ? 'Pencatatan dan penghapusan transaksi masuk/keluar dengan integritas stok atomik.' : 'Pemantauan dan filter riwayat transaksi stok masuk dan keluar.' }}
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-slate-900">Laporan Stok &amp; Transaksi</span>
                        <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">Fase 4</span>
                    </div>
                    <p class="mt-2 text-xs leading-relaxed text-slate-600">
                        Filter rentang tanggal untuk laporan stok masuk, stok keluar, rekap stok, dan cetak laporan.
                    </p>
                </div>

                @if ($pengguna->isAdmin())
                    <div class="rounded-2xl border border-indigo-200 bg-indigo-50/40 p-5 shadow-2xs">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-semibold text-indigo-950">Manajemen Pengguna</span>
                            <span class="rounded-full bg-indigo-100 px-2.5 py-0.5 text-xs font-medium text-indigo-700">Fase 4 • Admin</span>
                        </div>
                        <p class="mt-2 text-xs leading-relaxed text-indigo-900/80">
                            Kelola akun pengguna sistem (lihat, tambah, ubah, dan hapus akun admin maupun pimpinan).
                        </p>
                    </div>
                @endif
            </div>
        </section>
    </div>
@endsection
