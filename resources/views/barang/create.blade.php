@extends('layouts.app')

@section('title', 'Tambah Barang')
@section('header', 'Tambah Barang')

@section('content')
<div class="max-w-2xl">
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
        <div class="mb-6">
            <h2 class="text-sm font-semibold text-slate-900">Formulir Tambah Barang</h2>
            <p class="mt-1 text-xs text-slate-500">Stok awal barang baru adalah 0. Stok akan bertambah melalui transaksi Stok Masuk.</p>
        </div>

        <form method="POST" action="{{ route('barang.store') }}" class="space-y-5">
            @csrf

            <div>
                <x-input-label for="nama_barang" :required="true">Nama Barang</x-input-label>
                <x-text-input
                    id="nama_barang" name="nama_barang" type="text"
                    value="{{ old('nama_barang') }}"
                    placeholder="Contoh: Beras Premium 5kg"
                    :hasError="$errors->has('nama_barang')"
                    maxlength="100"
                    autofocus
                />
                <x-form-error name="nama_barang" />
            </div>

            <div>
                <x-input-label for="kategori" :required="true">Kategori</x-input-label>
                <x-text-input
                    id="kategori" name="kategori" type="text"
                    value="{{ old('kategori') }}"
                    placeholder="Contoh: SEMBAKO, ATK, ELEKTRONIK"
                    :hasError="$errors->has('kategori')"
                    maxlength="50"
                    list="list-kategori"
                />
                <datalist id="list-kategori">
                    @foreach (App\Models\Barang::select('kategori')->distinct()->orderBy('kategori')->pluck('kategori') as $kat)
                        <option value="{{ $kat }}">
                    @endforeach
                </datalist>
                <x-form-error name="kategori" />
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <x-input-label for="harga" :required="true">Harga (Rp)</x-input-label>
                    <x-text-input
                        id="harga" name="harga" type="number"
                        value="{{ old('harga') }}"
                        placeholder="0"
                        :hasError="$errors->has('harga')"
                        min="0" step="1" max="9999999999"
                    />
                    <x-form-error name="harga" />
                </div>
                <div>
                    <x-input-label for="satuan" :required="true">Satuan</x-input-label>
                    <x-text-input
                        id="satuan" name="satuan" type="text"
                        value="{{ old('satuan', 'pcs') }}"
                        placeholder="pcs, karung, dus, kg…"
                        :hasError="$errors->has('satuan')"
                        maxlength="20"
                        list="list-satuan"
                    />
                    <datalist id="list-satuan">
                        <option value="pcs">
                        <option value="karung">
                        <option value="dus">
                        <option value="kg">
                        <option value="liter">
                        <option value="rim">
                        <option value="lusin">
                    </datalist>
                    <x-form-error name="satuan" />
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                <button type="submit"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 transition cursor-pointer">
                    Simpan Barang
                </button>
                <a href="{{ route('barang.index') }}"
                    class="inline-flex items-center rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
