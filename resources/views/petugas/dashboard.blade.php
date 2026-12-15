@extends('layouts.petugas')

@section('title', 'Dashboard Petugas')
@section('page-heading', 'Dashboard')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold tracking-tight text-slate-900">
        Selamat Datang, {{ auth()->user()->name }}
    </h1>
    <p class="mt-1 text-sm text-slate-500">
        Berikut ringkasan antrean pasien hari ini.
    </p>
</div>

<!-- Poli Petugas -->
<div class="sq-card p-5 mb-6">
    <h3 class="mb-3 text-sm font-bold text-slate-800">
        Poli yang Ditugaskan
    </h3>

    <div class="flex flex-wrap gap-2">
        @forelse($daftarPoli as $poli)
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-teal-800 bg-teal-50 border border-teal-200/70 rounded-lg">
                <span class="w-1.5 h-1.5 rounded-full bg-teal-600"></span>
                {{ $poli->nama_poli }}
            </span>
        @empty
            <p class="text-sm text-rose-600">
                Anda belum mendapatkan penugasan Poli.
                Silakan hubungi Admin.
            </p>
        @endforelse
    </div>
</div>

<!-- Statistik -->
<div class="grid grid-cols-1 gap-4 mb-6 sm:grid-cols-2 xl:grid-cols-5">

    <div class="sq-card p-5">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Antrean</p>
        <h2 class="mt-2.5 text-3xl font-bold text-slate-900 tabular-nums">
            {{ $totalAntrean }}
        </h2>
    </div>

    <div class="sq-card p-5 border-l-4 border-l-amber-500">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Menunggu</p>
        <h2 class="mt-2.5 text-3xl font-bold text-amber-700 tabular-nums">
            {{ $antreanMenunggu }}
        </h2>
    </div>

    <div class="sq-card p-5 border-l-4 border-l-teal-600">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Dipanggil</p>
        <h2 class="mt-2.5 text-3xl font-bold text-teal-700 tabular-nums">
            {{ $antreanDipanggil }}
        </h2>
    </div>

    <div class="sq-card p-5 border-l-4 border-l-indigo-500">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Dilayani</p>
        <h2 class="mt-2.5 text-3xl font-bold text-indigo-700 tabular-nums">
            {{ $antreanDilayani }}
        </h2>
    </div>

    <div class="sq-card p-5 border-l-4 border-l-emerald-600">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Selesai</p>
        <h2 class="mt-2.5 text-3xl font-bold text-emerald-700 tabular-nums">
            {{ $antreanSelesai }}
        </h2>
    </div>

</div>

<!-- Antrean Terbaru -->
<div class="sq-card overflow-hidden">

    <div class="flex items-center justify-between p-5 border-b border-stone-200/80">
        <div>
            <h3 class="text-base font-bold text-slate-900">
                Antrean Terbaru
            </h3>
            <p class="text-xs text-slate-500 mt-0.5">
                Daftar antrean dari Poli yang Anda tangani.
            </p>
        </div>

        <a href="{{ route('petugas.antrian.index') }}"
           class="text-sm font-semibold text-teal-700 hover:text-teal-800 hover:underline underline-offset-4">
            Lihat Semua
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-slate-600">
            <thead class="sq-table-head">
                <tr>
                    <th class="px-6 py-3.5">Nomor</th>
                    <th class="px-6 py-3.5">Nama Pasien</th>
                    <th class="px-6 py-3.5">Poli</th>
                    <th class="px-6 py-3.5">Status</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-stone-100">
                @forelse($antreanTerbaru as $antrian)
                    <tr class="bg-white hover:bg-stone-50/70 transition-colors">
                        <td class="px-6 py-4 font-mono font-bold text-teal-700 tabular-nums">
                            {{ $antrian->nomor_antrean }}
                        </td>

                        <td class="px-6 py-4 font-medium text-slate-900">
                            {{ $antrian->user->name ?? 'Pasien' }}
                        </td>

                        <td class="px-6 py-4 text-slate-600">
                            {{ $antrian->poli->nama_poli ?? '-' }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium rounded-full bg-stone-100 text-slate-700 ring-1 ring-inset ring-stone-300">
                                {{ ucfirst($antrian->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-10 text-center text-sm text-slate-400">
                            Belum ada antrean hari ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
