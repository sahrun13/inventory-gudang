<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') — {{ config('app.name', 'Inventory Gudang') }}</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif
</head>
<body class="h-full font-sans text-slate-800 antialiased">
    @php
        $penggunaAktif = auth()->user();
        $adalahAdmin = $penggunaAktif?->isAdmin() ?? false;
    @endphp

    <div class="min-h-screen flex bg-slate-50">
        {{-- Backdrop Sidebar Mobile --}}
        <div
            id="sidebar-backdrop"
            class="fixed inset-0 z-30 hidden bg-slate-900/50 backdrop-blur-xs lg:hidden"
            aria-hidden="true"
        ></div>

        {{-- Sidebar Navigasi --}}
        <aside
            id="app-sidebar"
            class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col bg-slate-900 text-slate-200 transition-transform duration-200 ease-in-out lg:static lg:translate-x-0"
        >
            {{-- Logo Aplikasi --}}
            <div class="flex h-16 shrink-0 items-center justify-between border-b border-slate-800 px-6">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-600 text-white shadow-sm">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                        </svg>
                    </span>
                    <div>
                        <div class="text-sm font-semibold tracking-tight text-white">Inventory Gudang</div>
                        <div class="text-[11px] text-slate-400">Sistem Manajemen Stok</div>
                    </div>
                </a>

                <button
                    type="button"
                    id="sidebar-close"
                    class="rounded-md p-1.5 text-slate-400 hover:bg-slate-800 hover:text-white lg:hidden"
                    aria-label="Tutup menu"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Daftar Menu Berdasarkan Role --}}
            <nav class="flex-1 space-y-6 overflow-y-auto px-4 py-6" aria-label="Navigasi Utama">
                <div>
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Menu Utama</p>
                    <div class="mt-2 space-y-1">
                        <a
                            href="{{ route('dashboard') }}"
                            class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                        >
                            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                            </svg>
                            <span>Dashboard</span>
                        </a>
                    </div>
                </div>

                <div>
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Master Data</p>
                    <div class="mt-2 space-y-1">
                        <a
                            href="#"
                            onclick="return false;"
                            title="Modul Data Barang akan tersedia pada Fase 2"
                            class="flex items-center justify-between rounded-lg px-3 py-2.5 text-sm font-medium text-slate-400 hover:bg-slate-800/60 hover:text-slate-200 transition"
                        >
                            <span class="flex items-center gap-3">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                                </svg>
                                <span>Data Barang</span>
                            </span>
                            <span class="rounded bg-slate-800 px-1.5 py-0.5 text-[10px] font-medium text-slate-400">Fase 2</span>
                        </a>

                        <a
                            href="#"
                            onclick="return false;"
                            title="Modul Data Supplier akan tersedia pada Fase 2"
                            class="flex items-center justify-between rounded-lg px-3 py-2.5 text-sm font-medium text-slate-400 hover:bg-slate-800/60 hover:text-slate-200 transition"
                        >
                            <span class="flex items-center gap-3">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                                </svg>
                                <span>Data Supplier</span>
                            </span>
                            <span class="rounded bg-slate-800 px-1.5 py-0.5 text-[10px] font-medium text-slate-400">Fase 2</span>
                        </a>
                    </div>
                </div>

                <div>
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Transaksi Gudang</p>
                    <div class="mt-2 space-y-1">
                        <a
                            href="#"
                            onclick="return false;"
                            title="Modul Stok Masuk akan tersedia pada Fase 3"
                            class="flex items-center justify-between rounded-lg px-3 py-2.5 text-sm font-medium text-slate-400 hover:bg-slate-800/60 hover:text-slate-200 transition"
                        >
                            <span class="flex items-center gap-3">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                </svg>
                                <span>Stok Masuk</span>
                            </span>
                            <span class="rounded bg-slate-800 px-1.5 py-0.5 text-[10px] font-medium text-slate-400">Fase 3</span>
                        </a>

                        <a
                            href="#"
                            onclick="return false;"
                            title="Modul Stok Keluar akan tersedia pada Fase 3"
                            class="flex items-center justify-between rounded-lg px-3 py-2.5 text-sm font-medium text-slate-400 hover:bg-slate-800/60 hover:text-slate-200 transition"
                        >
                            <span class="flex items-center gap-3">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                                </svg>
                                <span>Stok Keluar</span>
                            </span>
                            <span class="rounded bg-slate-800 px-1.5 py-0.5 text-[10px] font-medium text-slate-400">Fase 3</span>
                        </a>
                    </div>
                </div>

                <div>
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Pelaporan</p>
                    <div class="mt-2 space-y-1">
                        <a
                            href="#"
                            onclick="return false;"
                            title="Modul Laporan akan tersedia pada Fase 4"
                            class="flex items-center justify-between rounded-lg px-3 py-2.5 text-sm font-medium text-slate-400 hover:bg-slate-800/60 hover:text-slate-200 transition"
                        >
                            <span class="flex items-center gap-3">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                </svg>
                                <span>Laporan Stok &amp; Transaksi</span>
                            </span>
                            <span class="rounded bg-slate-800 px-1.5 py-0.5 text-[10px] font-medium text-slate-400">Fase 4</span>
                        </a>
                    </div>
                </div>

                @if ($adalahAdmin)
                    <div>
                        <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Administrasi</p>
                        <div class="mt-2 space-y-1">
                            <a
                                href="#"
                                onclick="return false;"
                                title="Modul Manajemen Pengguna akan tersedia pada Fase 4"
                                class="flex items-center justify-between rounded-lg px-3 py-2.5 text-sm font-medium text-slate-400 hover:bg-slate-800/60 hover:text-slate-200 transition"
                            >
                                <span class="flex items-center gap-3">
                                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                    </svg>
                                    <span>Manajemen Pengguna</span>
                                </span>
                                <span class="rounded bg-slate-800 px-1.5 py-0.5 text-[10px] font-medium text-slate-400">Fase 4</span>
                            </a>
                        </div>
                    </div>
                @endif
            </nav>

            {{-- Info Pengguna di Bawah Sidebar --}}
            <div class="border-t border-slate-800 p-4">
                <div class="flex items-center gap-3 rounded-lg bg-slate-800/70 px-3 py-2.5">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-500/20 text-sm font-semibold uppercase text-indigo-300">
                        {{ strtoupper(substr($penggunaAktif?->username ?? 'U', 0, 1)) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-medium text-white">{{ $penggunaAktif?->username }}</p>
                        <p class="text-xs text-slate-400">
                            Role: <span class="font-medium text-slate-200">{{ $adalahAdmin ? 'Administrator' : 'Pimpinan' }}</span>
                        </p>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Area Konten Utama --}}
        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Topbar / Header --}}
            <header class="sticky top-0 z-20 flex h-16 shrink-0 items-center justify-between border-b border-slate-200 bg-white px-4 shadow-2xs sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        id="sidebar-open"
                        class="rounded-lg border border-slate-200 p-2 text-slate-600 hover:bg-slate-100 hover:text-slate-900 lg:hidden"
                        aria-label="Buka menu navigasi"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>

                    <div>
                        <h1 class="text-base font-semibold text-slate-900 sm:text-lg">@yield('header', 'Dashboard')</h1>
                    </div>
                </div>

                <div class="flex items-center gap-3 sm:gap-4">
                    <div class="hidden items-center gap-2.5 sm:flex">
                        <span class="text-sm font-medium text-slate-700">{{ $penggunaAktif?->username }}</span>
                        @if ($adalahAdmin)
                            <span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-medium text-indigo-700 ring-1 ring-inset ring-indigo-600/20">
                                Admin
                            </span>
                        @else
                            <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                Pimpinan
                            </span>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm font-medium text-slate-700 shadow-2xs transition hover:border-red-200 hover:bg-red-50 hover:text-red-700 focus:outline-none focus:ring-2 focus:ring-red-500/30 cursor-pointer"
                        >
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                            </svg>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </header>

            {{-- Konten Halaman --}}
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @if (session('status'))
                    <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="border-t border-slate-200 bg-white px-6 py-4 text-xs text-slate-500">
                &copy; {{ date('Y') }} Sistem Informasi Inventory Gudang. Seluruh hak cipta dilindungi.
            </footer>
        </div>
    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('app-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            const openBtn = document.getElementById('sidebar-open');
            const closeBtn = document.getElementById('sidebar-close');

            function openSidebar() {
                if (!sidebar || !backdrop) return;
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            }

            function closeSidebar() {
                if (!sidebar || !backdrop) return;
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }

            if (openBtn) openBtn.addEventListener('click', openSidebar);
            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            if (backdrop) backdrop.addEventListener('click', closeSidebar);
        })();
    </script>
</body>
</html>
