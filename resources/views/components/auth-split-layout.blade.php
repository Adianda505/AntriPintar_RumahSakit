@props([
    'title' => config('app.name', 'AntriPintar'),
    'badge' => 'AntriPintar Rumah Sakit',
    'headline' => 'Layanan Antrean Rumah Sakit Lebih Cepat & Tertib',
    'description' => 'Kelola pendaftaran dan pantau nomor antrean poli Anda secara real-time tanpa perlu menunggu lama di ruang tunggu.',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title }} - {{ config('app.name', 'AntriPintar') }}</title>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 bg-[#F7F8F6] antialiased">
        <div class="min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-8">
            <div class="w-full max-w-5xl bg-white rounded-2xl shadow-card-hover overflow-hidden grid grid-cols-1 lg:grid-cols-2 border border-stone-200/80">
                <!-- Left Panel: Editorial Info -->
                <div class="relative bg-[#0B3B38] text-white p-8 sm:p-10 lg:p-12 flex flex-col justify-between gap-8 overflow-hidden">
                    <div class="pointer-events-none absolute inset-0 opacity-[0.06]" style="background-image: linear-gradient(to right, #ffffff 1px, transparent 1px), linear-gradient(to bottom, #ffffff 1px, transparent 1px); background-size: 32px 32px;"></div>

                    <div class="relative z-10 flex flex-col gap-7">
                        <a href="/" class="inline-flex items-center gap-3 w-fit">
                            <div class="flex items-center justify-center w-9 h-9 rounded-lg bg-teal-600/40 border border-teal-400/30">
                                <svg class="w-5 h-5 text-teal-100" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </div>
                            <span class="text-base font-bold tracking-tight text-white">{{ $badge }}</span>
                        </a>

                        <div class="flex flex-col gap-3">
                            <h1 class="text-2xl sm:text-3xl font-bold leading-snug tracking-tight text-white">
                                {{ $headline }}
                            </h1>
                            <p class="text-sm sm:text-[15px] text-teal-100/80 leading-relaxed">
                                {{ $description }}
                            </p>
                        </div>

                        <ul class="flex flex-col gap-3.5 text-sm text-teal-50/90 pt-2">
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-md bg-teal-500/20 border border-teal-400/25">
                                    <svg class="h-3.5 w-3.5 text-teal-200" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </span>
                                <span>Daftar antrean poli secara online dari mana saja.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-md bg-teal-500/20 border border-teal-400/25">
                                    <svg class="h-3.5 w-3.5 text-teal-200" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </span>
                                <span>Pantau status panggilan antrean secara langsung.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-md bg-teal-500/20 border border-teal-400/25">
                                    <svg class="h-3.5 w-3.5 text-teal-200" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </span>
                                <span>Riwayat kunjungan tersimpan rapi dan aman.</span>
                            </li>
                        </ul>
                    </div>

                    <div class="relative z-10 pt-5 border-t border-white/10 text-xs text-teal-200/70">
                        Sistem Pelayanan Antrean Rumah Sakit Terintegrasi
                    </div>
                </div>

                <!-- Right Panel: Form Input -->
                <div class="p-8 sm:p-10 lg:p-12 flex flex-col justify-center bg-white">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
