@extends('layouts.app')

@section('title', 'Catat Stok Masuk')
@section('header', 'Catat Stok Masuk')

@section('content')
<div class="max-w-2xl">
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
        <div class="mb-6">
            <h2 class="text-sm font-semibold text-slate-900">Formulir Transaksi Stok Masuk</h2>
            <p class="mt-1 text-xs text-slate-500">Mencatat penerimaan barang dari supplier akan otomatis menambah jumlah stok barang terkait.</p>
        </div>

        <form method="POST" action="{{ route('stok-masuk.store') }}" class="space-y-5">
            @csrf

            <div>
                <x-input-label for="id_barang" :required="true">Barang</x-input-label>
                <select id="id_barang" name="id_barang"
                    class="w-full rounded-xl border {{ $errors->has('id_barang') ? 'border-red-400 focus:border-red-500 focus:ring-red-500/20' : 'border-slate-300 focus:border-indigo-500 focus:ring-indigo-500/20' }} px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs focus:outline-none focus:ring-2">
                    <option value="">-- Pilih Barang --</option>
                    @foreach ($daftarBarang as $barang)
                        <option value="{{ $barang->id_barang }}" @selected((string) old('id_barang') === (string) $barang->id_barang)>
                            {{ $barang->nama_barang }} (Stok saat ini: {{ number_format($barang->stok) }} {{ $barang->satuan }})
                        </option>
                    @endforeach
                </select>
                <x-form-error name="id_barang" />
            </div>

            <div>
                <x-input-label for="id_supplier" :required="true">Supplier</x-input-label>
                <select id="id_supplier" name="id_supplier"
                    class="w-full rounded-xl border {{ $errors->has('id_supplier') ? 'border-red-400 focus:border-red-500 focus:ring-red-500/20' : 'border-slate-300 focus:border-indigo-500 focus:ring-indigo-500/20' }} px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs focus:outline-none focus:ring-2">
                    <option value="">-- Pilih Supplier --</option>
                    @foreach ($daftarSupplier as $supplier)
                        <option value="{{ $supplier->id_supplier }}" @selected((string) old('id_supplier') === (string) $supplier->id_supplier)>
                            {{ $supplier->nama_supplier }}
                        </option>
                    @endforeach
                </select>
                <x-form-error name="id_supplier" />
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <x-input-label for="jumlah" :required="true">Jumlah Masuk</x-input-label>
                    <x-text-input
                        id="jumlah" name="jumlah" type="number"
                        value="{{ old('jumlah') }}"
                        placeholder="Minimal 1"
                        :hasError="$errors->has('jumlah')"
                        min="1" step="1"
                    />
                    <x-form-error name="jumlah" />
                </div>

                <div>
                    <x-input-label for="tgl_masuk" :required="true">Tanggal Masuk</x-input-label>
                    <x-text-input
                        id="tgl_masuk" name="tgl_masuk" type="date"
                        value="{{ old('tgl_masuk', date('Y-m-d')) }}"
                        :hasError="$errors->has('tgl_masuk')"
                    />
                    <x-form-error name="tgl_masuk" />
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                <button type="submit"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 transition cursor-pointer">
                    Simpan Stok Masuk
                </button>
                <a href="{{ route('stok-masuk.index') }}"
                    class="inline-flex items-center rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
