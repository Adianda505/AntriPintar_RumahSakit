<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Panel Petugas') - SmartQueue</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F7F8F6] text-slate-900 antialiased">

    <div class="min-h-screen md:flex">

        <!-- Sidebar -->
        <aside class="w-full bg-white border-b md:border-b-0 md:border-r border-stone-200/80 md:w-64 shrink-0">
            <div class="flex items-center gap-3 px-5 py-5 border-b border-stone-200/80">
                <div class="flex items-center justify-center w-9 h-9 bg-teal-700 rounded-lg text-white shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-base font-bold tracking-tight text-slate-900">
                        SmartQueue
                    </h1>
                    <p class="text-[11px] font-medium text-slate-400">Panel Petugas</p>
                </div>
            </div>

            <nav class="p-3.5 space-y-1 text-sm font-medium">

                <a href="{{ route('petugas.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors
                   {{ request()->routeIs('petugas.dashboard') ? 'bg-teal-50 text-teal-800 font-semibold' : 'text-slate-600 hover:bg-stone-100/80 hover:text-slate-900' }}">
                    <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('petugas.dashboard') ? 'text-teal-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13h8V3H3v10zm10 8h8V11h-8v10zM3 21h8v-6H3v6zm10-12h8V3h-8v6z" />
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('petugas.antrian.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors
                   {{ request()->routeIs('petugas.antrian.*') ? 'bg-teal-50 text-teal-800 font-semibold' : 'text-slate-600 hover:bg-stone-100/80 hover:text-slate-900' }}">
                    <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('petugas.antrian.*') ? 'text-teal-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    <span>Daftar Antrean</span>
                </a>

            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 min-w-0 flex flex-col">

            <header class="sticky top-0 z-30 flex items-center justify-between px-6 py-3.5 bg-white/90 backdrop-blur-md border-b border-stone-200/80">
                <div>
                    <h2 class="text-base sm:text-lg font-bold tracking-tight text-slate-900">
                        @yield('page-heading', 'Panel Petugas')
                    </h2>
                    <p class="text-xs text-slate-500">
                        Sistem Antrean Rumah Sakit
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <div class="hidden sm:flex items-center gap-2.5">
                        <div class="w-8 h-8 flex items-center justify-center rounded-full bg-teal-50 border border-teal-200/80 text-teal-800 text-xs font-bold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <span class="text-sm font-semibold text-slate-700">
                            {{ auth()->user()->name }}
                        </span>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center gap-1.5 px-3 py-2 text-sm font-medium text-rose-600 rounded-lg hover:bg-rose-50 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </header>

            <main class="flex-1 p-6 lg:p-8">
                @if(session('success'))
                    <div class="flex items-center gap-3 p-4 mb-5 text-sm text-emerald-900 bg-emerald-50 border border-emerald-200/80 rounded-xl">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="flex items-center gap-3 p-4 mb-5 text-sm text-rose-900 bg-rose-50 border border-rose-200/80 rounded-xl">
                        <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="font-medium">{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>

        </div>
    </div>

</body>
</html>
