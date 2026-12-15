@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@section('content')

<div class="mb-6">
    <h2 class="text-2xl font-bold tracking-tight text-slate-900">
        Selamat Datang, {{ auth()->user()->name }}
    </h2>
    <p class="mt-1 text-sm text-slate-500">
        Berikut ringkasan aktivitas rumah sakit hari ini.
    </p>
</div>

{{-- STATISTIK UTAMA --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">

    <div class="sq-card p-5">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Total Pasien
                </p>
                <h3 class="mt-2.5 text-3xl font-bold tracking-tight text-slate-900 tabular-nums">
                    {{ number_format($totalPasien) }}
                </h3>
            </div>
            <div class="flex items-center justify-center w-10 h-10 rounded-lg bg-teal-50 text-teal-700 border border-teal-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
        </div>
    </div>

    <div class="sq-card p-5">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Total Dokter
                </p>
                <h3 class="mt-2.5 text-3xl font-bold tracking-tight text-slate-900 tabular-nums">
                    {{ number_format($totalDokter) }}
                </h3>
            </div>
            <div class="flex items-center justify-center w-10 h-10 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>
    </div>

    <div class="sq-card p-5">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Poli Aktif
                </p>
                <h3 class="mt-2.5 text-3xl font-bold tracking-tight text-slate-900 tabular-nums">
                    {{ number_format($totalPoli) }}
                </h3>
            </div>
            <div class="flex items-center justify-center w-10 h-10 rounded-lg bg-sky-50 text-sky-700 border border-sky-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
        </div>
    </div>

    <div class="sq-card p-5">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Total Petugas
                </p>
                <h3 class="mt-2.5 text-3xl font-bold tracking-tight text-slate-900 tabular-nums">
                    {{ number_format($totalPetugas) }}
                </h3>
            </div>
            <div class="flex items-center justify-center w-10 h-10 rounded-lg bg-amber-50 text-amber-700 border border-amber-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                </svg>
            </div>
        </div>
    </div>

</div>

{{-- STATISTIK ANTREAN --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

    <div class="sq-card p-5 border-l-4 border-l-teal-700">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-slate-500">Antrean Hari Ini</p>
            <span class="w-2 h-2 rounded-full bg-teal-600"></span>
        </div>
        <h3 class="text-3xl font-bold text-slate-900 mt-2 tabular-nums">
            {{ $totalAntrianHariIni }}
        </h3>
    </div>

    <div class="sq-card p-5 border-l-4 border-l-amber-500">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-slate-500">Antrean Menunggu</p>
            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
        </div>
        <h3 class="text-3xl font-bold text-amber-700 mt-2 tabular-nums">
            {{ $antrianMenunggu }}
        </h3>
    </div>

    <div class="sq-card p-5 border-l-4 border-l-emerald-600">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-slate-500">Antrean Dipanggil</p>
            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
        </div>
        <h3 class="text-3xl font-bold text-emerald-700 mt-2 tabular-nums">
            {{ $antrianDipanggil }}
        </h3>
    </div>

</div>

{{-- GRAFIK DAN INFORMASI --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-5 mb-6">

    <div class="xl:col-span-2 sq-card p-5 sm:p-6">

        <div class="mb-5">
            <h3 class="text-base font-bold text-slate-900">
                Statistik Antrean
            </h3>
            <p class="text-xs text-slate-500 mt-0.5">
                Jumlah antrean selama tujuh hari terakhir.
            </p>
        </div>

        <div class="relative h-72">
            <canvas id="queueChart"></canvas>
        </div>

    </div>

    <div class="sq-card p-5 sm:p-6">

        <h3 class="text-base font-bold text-slate-900 mb-4">
            Informasi Sistem
        </h3>

        <div class="space-y-4">

            <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                <span class="text-sm text-slate-500">Tanggal</span>
                <span class="text-sm font-semibold text-slate-800">
                    {{ now()->translatedFormat('d F Y') }}
                </span>
            </div>

            <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                <span class="text-sm text-slate-500">Poli Aktif</span>
                <span class="text-sm font-semibold text-slate-800 tabular-nums">
                    {{ $totalPoli }}
                </span>
            </div>

            <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                <span class="text-sm text-slate-500">Total Antrean</span>
                <span class="text-sm font-semibold text-slate-800 tabular-nums">
                    {{ $totalAntrianHariIni }}
                </span>
            </div>

            <div class="pt-1">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-medium text-emerald-800 bg-emerald-50 ring-1 ring-inset ring-emerald-600/20 rounded-full">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                    Sistem Aktif
                </span>
            </div>

        </div>

    </div>

</div>

{{-- TABEL ANTREAN TERBARU --}}
<div class="sq-card overflow-hidden">

    <div class="flex items-center justify-between p-5 border-b border-stone-200/80">
        <div>
            <h3 class="text-base font-bold text-slate-900">
                Antrean Terbaru
            </h3>
            <p class="text-xs text-slate-500 mt-0.5">
                Daftar antrean pasien hari ini.
            </p>
        </div>
    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-sm text-left text-slate-600">

            <thead class="sq-table-head">
                <tr>
                    <th class="px-6 py-3.5">Pasien</th>
                    <th class="px-6 py-3.5">Poli</th>
                    <th class="px-6 py-3.5">Nomor Antrean</th>
                    <th class="px-6 py-3.5">Status</th>
                    <th class="px-6 py-3.5">Tanggal</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-stone-100">

                @forelse($antrianTerbaru as $antrian)
                    <tr class="bg-white hover:bg-stone-50/70 transition-colors">

                        <td class="px-6 py-4 font-medium text-slate-900">
                            {{ $antrian->user->name ?? 'Pasien tidak ditemukan' }}
                        </td>

                        <td class="px-6 py-4 text-slate-600">
                            {{ $antrian->poli->nama_poli ?? '-' }}
                        </td>

                        <td class="px-6 py-4 font-mono font-semibold text-teal-700 tabular-nums">
                            {{ $antrian->nomor_antrean }}
                        </td>

                        <td class="px-6 py-4">
                            @php
                                $statusClass = match($antrian->status) {
                                    'menunggu' => 'bg-amber-50 text-amber-800 ring-amber-600/20',
                                    'dipanggil' => 'bg-teal-50 text-teal-800 ring-teal-600/20',
                                    'dilayani' => 'bg-indigo-50 text-indigo-800 ring-indigo-600/20',
                                    'selesai' => 'bg-emerald-50 text-emerald-800 ring-emerald-600/20',
                                    'dilewati' => 'bg-rose-50 text-rose-800 ring-rose-600/20',
                                    default => 'bg-stone-100 text-slate-700 ring-stone-300',
                                };
                            @endphp

                            <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium rounded-full ring-1 ring-inset {{ $statusClass }}">
                                {{ ucfirst($antrian->status) }}
                            </span>
                        </td>

                        <td class="px-6 py-4 text-slate-500 tabular-nums">
                            {{ $antrian->tanggal_antrean }}
                        </td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="5"
                            class="px-6 py-10 text-center text-sm text-slate-400">
                            Belum ada antrean hari ini.
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const canvas = document.getElementById('queueChart');

        if (!canvas || !window.Chart) return;

        new Chart(canvas, {
            type: 'line',
            data: {
                labels: @json($labelGrafik),
                datasets: [{
                    label: 'Jumlah Antrean',
                    data: @json($nilaiGrafik),
                    borderColor: '#0F766E',
                    backgroundColor: 'rgba(15, 118, 110, 0.10)',
                    fill: true,
                    tension: 0.35,
                    borderWidth: 2,
                    pointRadius: 4,
                    pointBackgroundColor: '#0F766E'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'bottom'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    });
</script>
@endpush
