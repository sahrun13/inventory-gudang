@extends('layouts.app')

@section('title', 'Ubah Pengguna')
@section('header', 'Ubah Pengguna')

@section('content')
<div class="max-w-2xl">
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
        <div class="mb-6">
            <h2 class="text-sm font-semibold text-slate-900">Formulir Ubah Pengguna</h2>
            <p class="mt-1 text-xs text-slate-500">
                Kosongkan kolom kata sandi jika tidak ingin mengubah password.
                Jika diisi, kata sandi baru akan dienkripsi dengan Bcrypt.
            </p>
        </div>

        <form method="POST" action="{{ route('pengguna.update', $pengguna) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <x-input-label for="username" :required="true">Username</x-input-label>
                <x-text-input
                    id="username" name="username" type="text"
                    value="{{ old('username', $pengguna->username) }}"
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
                    <option value="admin" @selected(old('role', $pengguna->role) === 'admin')>Admin</option>
                    <option value="pimpinan" @selected(old('role', $pengguna->role) === 'pimpinan')>Pimpinan</option>
                </select>
                <x-form-error name="role" />
            </div>

            <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3">
                <p class="text-xs font-medium text-amber-800">Ubah Kata Sandi (opsional)</p>
                <p class="mt-0.5 text-xs text-amber-700">Kosongkan jika tidak ingin mengubah kata sandi.</p>
            </div>

            <div>
                <x-input-label for="password">Kata Sandi Baru</x-input-label>
                <x-text-input
                    id="password" name="password" type="password"
                    placeholder="Kosongkan jika tidak diubah"
                    :hasError="$errors->has('password')"
                    autocomplete="new-password"
                />
                <x-form-error name="password" />
            </div>

            <div>
                <x-input-label for="password_confirmation">Konfirmasi Kata Sandi Baru</x-input-label>
                <x-text-input
                    id="password_confirmation" name="password_confirmation" type="password"
                    placeholder="Ulangi kata sandi baru"
                    :hasError="$errors->has('password_confirmation')"
                    autocomplete="new-password"
                />
            </div>

            <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                <button type="submit"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 transition cursor-pointer">
                    Perbarui Pengguna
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
