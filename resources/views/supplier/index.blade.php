@extends('layouts.app')

@section('title', 'Data Supplier')
@section('header', 'Data Supplier')

@section('content')
<div class="space-y-5">

    {{-- Toolbar Pencarian --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
        <form method="GET" action="{{ route('supplier.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
            <div class="flex-1">
                <label for="search" class="block text-xs font-medium text-slate-600 mb-1">Cari Supplier</label>
                <input
                    id="search" name="search" type="text"
                    value="{{ $pencarian }}"
                    placeholder="Nama, alamat, atau nomor HP…"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >
            </div>
            <div class="flex gap-2">
                <button type="submit"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-slate-800 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-slate-700 transition cursor-pointer">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                    Cari
                </button>
                @if ($pencarian)
                    <a href="{{ route('supplier.index') }}"
                        class="inline-flex items-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 shadow-2xs hover:bg-slate-50 transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Tabel Data Supplier --}}
    <div class="rounded-2xl border border-slate-200 bg-white shadow-2xs overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="text-sm font-semibold text-slate-900">Daftar Supplier</h2>
                <p class="text-xs text-slate-500 mt-0.5">Total {{ $daftarSupplier->total() }} supplier ditemukan</p>
            </div>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('supplier.create') }}"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    Tambah Supplier
                </a>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 text-left">No</th>
                        <th class="px-5 py-3 text-left">Nama Supplier</th>
                        <th class="px-5 py-3 text-left">Alamat</th>
                        <th class="px-5 py-3 text-left">Nomor HP</th>
                        @if (auth()->user()->isAdmin())
                            <th class="px-5 py-3 text-center">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($daftarSupplier as $supplier)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-5 py-3.5 text-slate-500">{{ $daftarSupplier->firstItem() + $loop->index }}</td>
                            <td class="px-5 py-3.5 font-medium text-slate-900">{{ $supplier->nama_supplier }}</td>
                            <td class="px-5 py-3.5 text-slate-600 max-w-xs truncate">{{ $supplier->alamat ?? '-' }}</td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $supplier->no_hp ?? '-' }}</td>
                            @if (auth()->user()->isAdmin())
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('supplier.edit', $supplier) }}"
                                            class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700 transition">
                                            Ubah
                                        </a>
                                        <form method="POST" action="{{ route('supplier.destroy', $supplier) }}"
                                            onsubmit="return confirm('Hapus supplier {{ addslashes($supplier->nama_supplier) }}? Tindakan ini tidak dapat dibatalkan.')">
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
                            <td colspan="{{ auth()->user()->isAdmin() ? 5 : 4 }}" class="px-5 py-12 text-center text-sm text-slate-500">
                                <div class="flex flex-col items-center gap-2">
                                    <svg class="h-10 w-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/></svg>
                                    <span>Tidak ada data supplier{{ $pencarian ? " untuk pencarian \"$pencarian\"" : '' }}.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($daftarSupplier->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">
                {{ $daftarSupplier->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
