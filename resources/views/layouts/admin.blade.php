<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard Admin') - SmartQueue</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F7F8F6] text-slate-900 antialiased">

    {{-- SIDEBAR --}}
    <aside id="logo-sidebar"
        class="fixed top-0 left-0 z-40 w-64 h-screen transition-transform -translate-x-full sm:translate-x-0"
        aria-label="Sidebar">

        <div class="flex flex-col h-full px-3.5 py-5 overflow-y-auto bg-white border-r border-stone-200/80">

            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-2.5 mb-7 group">
                <div
                    class="flex items-center justify-center w-9 h-9 bg-teal-700 rounded-lg text-white shadow-sm group-hover:bg-teal-800 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5" />
                    </svg>
                </div>

                <div>
                    <span class="text-base font-bold tracking-tight text-slate-900">
                        SmartQueue
                    </span>
                    <p class="text-[11px] font-medium text-slate-400">Hospital Management</p>
                </div>
            </a>

            <div class="px-2.5 mb-2 text-[11px] font-semibold tracking-wider text-slate-400 uppercase">
                Menu Utama
            </div>

            <ul class="space-y-1 text-sm font-medium flex-1">

                <li>
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors
                        {{ request()->routeIs('admin.dashboard') ? 'bg-teal-50 text-teal-800 font-semibold' : 'text-slate-600 hover:bg-stone-100/80 hover:text-slate-900' }}">

                        <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('admin.dashboard') ? 'text-teal-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 13h8V3H3v10zm10 8h8V11h-8v10zM3 21h8v-6H3v6zm10-12h8V3h-8v6z" />
                        </svg>

                        <span>Dashboard</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.poli.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors
                        {{ request()->routeIs('admin.poli.*') ? 'bg-teal-50 text-teal-800 font-semibold' : 'text-slate-600 hover:bg-stone-100/80 hover:text-slate-900' }}">

                        <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('admin.poli.*') ? 'text-teal-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>

                        <span>Data Poli</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.dokter.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors
                        {{ request()->routeIs('admin.dokter.*') ? 'bg-teal-50 text-teal-800 font-semibold' : 'text-slate-600 hover:bg-stone-100/80 hover:text-slate-900' }}">
                        <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('admin.dokter.*') ? 'text-teal-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Data Dokter</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.petugas.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors
                        {{ request()->routeIs('admin.petugas.*') ? 'bg-teal-50 text-teal-800 font-semibold' : 'text-slate-600 hover:bg-stone-100/80 hover:text-slate-900' }}">
                        <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('admin.petugas.*') ? 'text-teal-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                        </svg>
                        <span>Data Petugas</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.pasien.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors
                        {{ request()->routeIs('admin.pasien.*') ? 'bg-teal-50 text-teal-800 font-semibold' : 'text-slate-600 hover:bg-stone-100/80 hover:text-slate-900' }}">
                        <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('admin.pasien.*') ? 'text-teal-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Data Pasien</span>
                    </a>
                </li>

                {{-- <li>
                    <a href="{{ route('admin.antrian.index') }}"
                        class="flex items-center p-3 rounded-lg text-gray-700 hover:bg-gray-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        <span class="ms-3">Data Antrean</span>
                    </a>
                </li> --}}

                <li>
                    <a href="{{ route('admin.laporan.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors
                        {{ request()->routeIs('admin.laporan.*') ? 'bg-teal-50 text-teal-800 font-semibold' : 'text-slate-600 hover:bg-stone-100/80 hover:text-slate-900' }}">

                        <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('admin.laporan.*') ? 'text-teal-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 3v18h18M18 17V9M13 17V5M8 17v-3" />
                        </svg>

                        <span>Laporan Antrean</span>
                    </a>
                </li>

            </ul>

            <div class="pt-4 mt-4 border-t border-stone-200/80">
                <div class="px-2.5 mb-2 text-[11px] font-semibold tracking-wider text-slate-400 uppercase">
                    Akun
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="flex items-center gap-3 w-full px-3 py-2.5 text-sm font-medium text-rose-600 rounded-lg hover:bg-rose-50 transition-colors">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>

        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <div class="sm:ml-64 min-h-screen flex flex-col">

        {{-- HEADER --}}
        <nav class="sticky top-0 z-30 bg-white/90 backdrop-blur-md border-b border-stone-200/80 px-4 sm:px-6 lg:px-8 py-3.5">
            <div class="flex items-center justify-between gap-4">

                <div class="flex items-center gap-3">
                    <button data-drawer-target="logo-sidebar" data-drawer-toggle="logo-sidebar" aria-controls="logo-sidebar"
                        type="button" class="sm:hidden p-2 text-slate-600 rounded-lg hover:bg-stone-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <div>
                        <h1 class="text-base sm:text-lg font-bold tracking-tight text-slate-900">
                            @yield('page-title', 'Dashboard')
                        </h1>
                        <p class="text-xs text-slate-500">
                            Sistem Antrean Rumah Sakit
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-semibold text-slate-800 leading-tight">
                            {{ auth()->user()->name }}
                        </p>
                        <p class="text-[11px] font-medium text-slate-400">Administrator</p>
                    </div>

                    <div
                        class="w-9 h-9 flex items-center justify-center rounded-full bg-teal-50 border border-teal-200/80 text-teal-800 text-sm font-bold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </div>

            </div>
        </nav>

        <main class="flex-1 p-4 md:p-6 lg:p-8">

            {{-- SUCCESS MESSAGE --}}
            @if (session('success'))
                <div class="flex items-center gap-3 p-4 mb-5 text-sm text-emerald-900 rounded-xl bg-emerald-50 border border-emerald-200/80"
                    role="alert">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="font-medium">
                        {{ session('success') }}
                    </span>
                </div>
            @endif

            {{-- ERROR MESSAGE --}}
            @if (session('error'))
                <div class="flex items-center gap-3 p-4 mb-5 text-sm text-rose-900 rounded-xl bg-rose-50 border border-rose-200/80"
                    role="alert">
                    <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="font-medium">
                        {{ session('error') }}
                    </span>
                </div>
            @endif

            @yield('content')

        </main>

        <footer class="px-6 py-4 text-center text-xs text-slate-400 border-t border-stone-200/60">
            © {{ date('Y') }} SmartQueue Hospital. All rights reserved.
        </footer>

    </div>

    {{-- POP UP KONFIRMASI HAPUS / UBAH STATUS (tidak default browser) --}}
    @include('admin.partials.delete-modal')

    @stack('scripts')
</body>

</html>
