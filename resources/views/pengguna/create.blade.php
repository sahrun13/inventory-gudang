@extends('layouts.app')

@section('title', 'Tambah Pengguna')
@section('header', 'Tambah Pengguna')

@section('content')
<div class="max-w-2xl">
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
        <div class="mb-6">
            <h2 class="text-sm font-semibold text-slate-900">Formulir Tambah Pengguna</h2>
            <p class="mt-1 text-xs text-slate-500">Kata sandi akan dienkripsi dengan Bcrypt secara otomatis.</p>
        </div>

        <form method="POST" action="{{ route('pengguna.store') }}" class="space-y-5">
            @csrf

            <div>
                <x-input-label for="username" :required="true">Username</x-input-label>
                <x-text-input
                    id="username" name="username" type="text"
                    value="{{ old('username') }}"
                    placeholder="Contoh: operator1"
                    :hasError="$errors->has('username')"
                    maxlength="50"
                    autofocus
                    autocomplete="off"
                />
                <x-form-error name="username" />
            </div>

            <div>
                <x-input-label for="role" :required="true">Role</x-input-label>
                <select id="role" name="role"
                    class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs transition focus:outline-none focus:ring-2 {{ $errors->has('role') ? 'border-red-400 bg-red-50 focus:border-red-500 focus:ring-red-500/20' : 'border-slate-300 bg-white focus:border-indigo-500 focus:ring-indigo-500/20' }}">
                    <option value="">— Pilih Role —</option>
                    <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                    <option value="pimpinan" @selected(old('role') === 'pimpinan')>Pimpinan</option>
                </select>
                <x-form-error name="role" />
            </div>

            <div>
                <x-input-label for="password" :required="true">Kata Sandi</x-input-label>
                <x-text-input
                    id="password" name="password" type="password"
                    placeholder="Minimal 6 karakter"
                    :hasError="$errors->has('password')"
                    autocomplete="new-password"
                />
                <x-form-error name="password" />
            </div>

            <div>
                <x-input-label for="password_confirmation" :required="true">Konfirmasi Kata Sandi</x-input-label>
                <x-text-input
                    id="password_confirmation" name="password_confirmation" type="password"
                    placeholder="Ulangi kata sandi"
                    :hasError="$errors->has('password_confirmation')"
                    autocomplete="new-password"
                />
            </div>

            <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                <button type="submit"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 transition cursor-pointer">
                    Simpan Pengguna
                </button>
                <a href="{{ route('pengguna.index') }}"
                    class="inline-flex items-center rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
