<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SmartQueue Pasien')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F7F8F6] text-slate-900 antialiased">

<div class="min-h-screen flex">

    <!-- Sidebar -->
    <aside class="hidden md:flex w-64 flex-col bg-white border-r border-stone-200/80 shrink-0">
        <div class="h-16 flex items-center gap-3 px-5 border-b border-stone-200/80">
            <div class="flex items-center justify-center w-9 h-9 bg-teal-700 rounded-lg text-white shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5" />
                </svg>
            </div>
            <div>
                <span class="text-base font-bold tracking-tight text-slate-900">SmartQueue</span>
                <p class="text-[11px] font-medium text-slate-400 leading-none mt-0.5">Portal Pasien</p>
            </div>
        </div>

        <div class="px-3.5 py-5 flex-1">
            <p class="px-2.5 mb-2 text-[11px] font-semibold tracking-wider text-slate-400 uppercase">
                Menu Pasien
            </p>

            <nav class="space-y-1 text-sm font-medium">
                <a href="{{ route('pasien.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors {{ request()->routeIs('pasien.dashboard') ? 'bg-teal-50 text-teal-800 font-semibold' : 'text-slate-600 hover:bg-stone-100/80 hover:text-slate-900' }}">
                    <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('pasien.dashboard') ? 'text-teal-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('pasien.antrian.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors {{ request()->routeIs('pasien.antrian.index') ? 'bg-teal-50 text-teal-800 font-semibold' : 'text-slate-600 hover:bg-stone-100/80 hover:text-slate-900' }}">
                    <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('pasien.antrian.index') ? 'text-teal-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Ambil Antrean</span>
                </a>

                <a href="{{ route('pasien.antrian.riwayat') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors {{ request()->routeIs('pasien.antrian.riwayat') ? 'bg-teal-50 text-teal-800 font-semibold' : 'text-slate-600 hover:bg-stone-100/80 hover:text-slate-900' }}">
                    <svg class="w-[18px] h-[18px] shrink-0 {{ request()->routeIs('pasien.antrian.riwayat') ? 'text-teal-700' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Riwayat Antrean</span>
                </a>
            </nav>
        </div>

        <div class="mt-auto p-4 border-t border-stone-200/80">
            <div class="flex items-center gap-3 mb-3 px-1">
                <div class="w-8 h-8 flex items-center justify-center rounded-full bg-teal-50 border border-teal-200/80 text-teal-800 text-xs font-bold shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="font-semibold text-sm text-slate-800 truncate">
                        {{ auth()->user()->name }}
                    </p>
                    <p class="text-[11px] text-slate-400">Pasien</p>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="flex items-center gap-2.5 w-full text-left px-3 py-2 text-sm font-medium text-rose-600 rounded-lg hover:bg-rose-50 transition-colors">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main content -->
    <div class="flex-1 min-w-0 flex flex-col">

        <header class="sticky top-0 z-30 h-16 bg-white/90 backdrop-blur-md border-b border-stone-200/80 flex items-center justify-between px-4 md:px-8">
            <div class="font-bold text-slate-900 tracking-tight">
                SmartQueue Rumah Sakit
            </div>

            <div class="flex items-center gap-3">
                <span class="text-sm text-slate-500">
                    Halo, <span class="font-semibold text-slate-800">{{ auth()->user()->name }}</span>
                </span>
            </div>
        </header>

        <!-- Mobile navigation -->
        <nav class="md:hidden flex gap-2 overflow-x-auto bg-white border-b border-stone-200/80 px-4 py-2.5">
            <a href="{{ route('pasien.dashboard') }}" class="px-3 py-1.5 rounded-lg text-xs font-medium whitespace-nowrap {{ request()->routeIs('pasien.dashboard') ? 'bg-teal-50 text-teal-800 font-semibold' : 'text-slate-600' }}">Dashboard</a>
            <a href="{{ route('pasien.antrian.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-medium whitespace-nowrap {{ request()->routeIs('pasien.antrian.index') ? 'bg-teal-50 text-teal-800 font-semibold' : 'text-slate-600' }}">Ambil Antrean</a>
            <a href="{{ route('pasien.antrian.riwayat') }}" class="px-3 py-1.5 rounded-lg text-xs font-medium whitespace-nowrap {{ request()->routeIs('pasien.antrian.riwayat') ? 'bg-teal-50 text-teal-800 font-semibold' : 'text-slate-600' }}">Riwayat</a>
        </nav>

        <main class="flex-1 p-4 md:p-8">
            @if(session('success'))
                <div class="flex items-center gap-3 mb-5 p-4 text-sm text-emerald-900 bg-emerald-50 border border-emerald-200/80 rounded-xl">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('warning'))
                <div class="flex items-center gap-3 mb-5 p-4 text-sm text-amber-900 bg-amber-50 border border-amber-200/80 rounded-xl">
                    <svg class="w-5 h-5 text-amber-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span class="font-medium">{{ session('warning') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 p-4 text-sm text-rose-900 bg-rose-50 border border-rose-200/80 rounded-xl">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

    </div>
</div>

</body>
</html>
