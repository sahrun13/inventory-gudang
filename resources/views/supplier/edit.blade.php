@extends('layouts.app')

@section('title', 'Ubah Supplier')
@section('header', 'Ubah Supplier')

@section('content')
<div class="max-w-2xl">
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
        <div class="mb-6">
            <h2 class="text-sm font-semibold text-slate-900">Formulir Ubah Supplier</h2>
        </div>

        <form method="POST" action="{{ route('supplier.update', $supplier) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <x-input-label for="nama_supplier" :required="true">Nama Supplier</x-input-label>
                <x-text-input
                    id="nama_supplier" name="nama_supplier" type="text"
                    value="{{ old('nama_supplier', $supplier->nama_supplier) }}"
                    placeholder="Contoh: PT Sinar Abadi Kendari"
                    :hasError="$errors->has('nama_supplier')"
                    maxlength="100"
                    autofocus
                />
                <x-form-error name="nama_supplier" />
            </div>

            <div>
                <x-input-label for="alamat">Alamat</x-input-label>
                <textarea
                    id="alamat" name="alamat"
                    rows="3"
                    placeholder="Alamat lengkap supplier (opsional)"
                    maxlength="255"
                    class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 @error('alamat') border-red-400 bg-red-50 @enderror"
                >{{ old('alamat', $supplier->alamat) }}</textarea>
                <x-form-error name="alamat" />
            </div>

            <div>
                <x-input-label for="no_hp">Nomor HP</x-input-label>
                <x-text-input
                    id="no_hp" name="no_hp" type="tel"
                    value="{{ old('no_hp', $supplier->no_hp) }}"
                    placeholder="Contoh: 08219999001"
                    :hasError="$errors->has('no_hp')"
                    maxlength="15"
                />
                <x-form-error name="no_hp" />
            </div>

            <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                <button type="submit"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 transition cursor-pointer">
                    Perbarui Supplier
                </button>
                <a href="{{ route('supplier.index') }}"
                    class="inline-flex items-center rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
