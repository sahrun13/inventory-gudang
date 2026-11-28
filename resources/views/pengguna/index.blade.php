@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('header', 'Manajemen Pengguna')

@section('content')
<div class="space-y-5">

    {{-- Toolbar Pencarian + Filter Role --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
        <form method="GET" action="{{ route('pengguna.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
            <div class="flex-1">
                <label for="search" class="block text-xs font-medium text-slate-600 mb-1">Cari Username</label>
                <input
                    id="search" name="search" type="text"
                    value="{{ $pencarian }}"
                    placeholder="Cari berdasarkan username…"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >
            </div>
            <div>
                <label for="role" class="block text-xs font-medium text-slate-600 mb-1">Role</label>
                <select id="role" name="role"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    <option value="">Semua Role</option>
                    <option value="admin" @selected($roleTerpilih === 'admin')>Admin</option>
                    <option value="pimpinan" @selected($roleTerpilih === 'pimpinan')>Pimpinan</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-slate-800 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-slate-700 transition cursor-pointer">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                    Cari
                </button>
                @if ($pencarian || $roleTerpilih)
                    <a href="{{ route('pengguna.index') }}"
                        class="inline-flex items-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 shadow-2xs hover:bg-slate-50 transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Tabel Pengguna --}}
    <div class="rounded-2xl border border-slate-200 bg-white shadow-2xs overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="text-sm font-semibold text-slate-900">Daftar Pengguna</h2>
                <p class="text-xs text-slate-500 mt-0.5">Total {{ $daftarPengguna->total() }} pengguna ditemukan</p>
            </div>
            <a href="{{ route('pengguna.create') }}"
                class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 transition">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Tambah Pengguna
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 text-left">No</th>
                        <th class="px-5 py-3 text-left">Username</th>
                        <th class="px-5 py-3 text-left">Role</th>
                        <th class="px-5 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($daftarPengguna as $pengguna)
                        <tr class="hover:bg-slate-50/60 transition {{ $pengguna->id_user === auth()->id() ? 'bg-indigo-50/40' : '' }}">
                            <td class="px-5 py-3.5 text-slate-500">{{ $daftarPengguna->firstItem() + $loop->index }}</td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-2.5">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-xs font-semibold uppercase text-indigo-700">
                                        {{ strtoupper(substr($pengguna->username, 0, 1)) }}
                                    </span>
                                    <span class="font-medium text-slate-900">{{ $pengguna->username }}</span>
                                    @if ($pengguna->id_user === auth()->id())
                                        <span class="rounded-full bg-indigo-100 px-2 py-0.5 text-[10px] font-medium text-indigo-700">Anda</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                @if ($pengguna->role === 'admin')
                                    <span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-medium text-indigo-700 ring-1 ring-inset ring-indigo-600/20">
                                        Admin
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                        Pimpinan
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('pengguna.edit', $pengguna) }}"
                                        class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700 transition">
                                        Ubah
                                    </a>
                                    @if ($pengguna->id_user !== auth()->id())
                                        <form method="POST" action="{{ route('pengguna.destroy', $pengguna) }}"
                                            onsubmit="return confirm('Hapus pengguna {{ addslashes($pengguna->username) }}? Tindakan ini tidak dapat dibatalkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex items-center rounded-lg border border-red-200 bg-white px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50 hover:border-red-300 transition cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="inline-flex items-center rounded-lg border border-slate-100 bg-slate-50 px-3 py-1.5 text-xs text-slate-400 cursor-not-allowed" title="Tidak dapat menghapus akun sendiri">
                                            Hapus
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-12 text-center text-sm text-slate-500">
                                <div class="flex flex-col items-center gap-2">
                                    <svg class="h-10 w-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg>
                                    <span>Tidak ada pengguna ditemukan.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($daftarPengguna->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">
                {{ $daftarPengguna->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
